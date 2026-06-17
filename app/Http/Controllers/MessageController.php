<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class MessageController extends Controller
{
    /**
     * Construct - middleware authentication
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    // ══════════════════════════════════════════════════════════
    // INBOX - Daftar percakapan
    // ══════════════════════════════════════════════════════════

    /**
     * Tampilkan inbox (list percakapan)
     */
    public function inbox(): View
    {
        $user = auth()->user();
        
        // Ambil semua pesan yang diterima user
        $messages = Message::where('recipient_id', $user->id)
            ->orWhere('sender_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Group messages by conversation (get unique other_user per conversation)
        $conversations = $this->groupConversations($messages, $user->id);

        // Count unread messages
        $unreadCount = Message::where('recipient_id', $user->id)
            ->where('is_read', false)
            ->count();

        return view('messages.inbox', [
            'conversations' => $conversations,
            'unreadCount' => $unreadCount,
        ]);
    }

    // ══════════════════════════════════════════════════════════
    // SHOW - Detail percakapan dengan satu user
    // ══════════════════════════════════════════════════════════

    /**
     * Tampilkan detail percakapan dengan user tertentu
     */
    public function show(User $user): View
    {
        $currentUser = auth()->user();

        // Validasi - user hanya bisa chat dengan coach atau member
        $this->validateConversation($currentUser, $user);

        // Ambil semua pesan dalam percakapan
        $messages = Message::conversation($currentUser->id, $user->id)->get();

        // Mark semua pesan dari $user ke $currentUser sebagai read
        Message::where('sender_id', $user->id)
            ->where('recipient_id', $currentUser->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return view('messages.show', [
            'otherUser' => $user,
            'messages' => $messages,
        ]);
    }

    // ══════════════════════════════════════════════════════════
    // STORE - Kirim pesan baru
    // ══════════════════════════════════════════════════════════

    /**
     * Simpan dan kirim pesan baru
     */
    public function store(Request $request, User $user): RedirectResponse
    {
        $currentUser = auth()->user();

        // Validasi
        $this->validateConversation($currentUser, $user);

        $validated = $request->validate([
            'content' => 'required|string|min:1|max:5000',
        ], [
            'content.required' => 'Pesan tidak boleh kosong',
            'content.min' => 'Pesan minimal 1 karakter',
            'content.max' => 'Pesan maksimal 5000 karakter',
        ]);

        // Buat pesan baru
        Message::create([
            'sender_id' => $currentUser->id,
            'recipient_id' => $user->id,
            'content' => $validated['content'],
        ]);

        // Redirect kembali ke percakapan
        return redirect()->route('messages.show', $user)
            ->with('success', 'Pesan terkirim');
    }

    // ══════════════════════════════════════════════════════════
    // API - Get unread count (untuk badge di navbar)
    // ══════════════════════════════════════════════════════════

    /**
     * Get unread message count - untuk AJAX/navbar badge
     */
    public function getUnreadCount()
    {
        $count = Message::where('recipient_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return response()->json(['unread_count' => $count]);
    }

    // ══════════════════════════════════════════════════════════
    // API - Get recent conversations (untuk quick sidebar)
    // ══════════════════════════════════════════════════════════

    /**
     * Get recent conversations - untuk sidebar atau quick menu
     */
    public function getRecentConversations()
    {
        $user = auth()->user();

        $messages = Message::where('recipient_id', $user->id)
            ->orWhere('sender_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $conversations = $this->groupConversations($messages, $user->id)
            ->take(5); // Hanya ambil 5 percakapan terbaru

        return response()->json($conversations);
    }

    // ══════════════════════════════════════════════════════════
    // HELPER METHODS
    // ══════════════════════════════════════════════════════════

    /**
     * Group messages by conversation (unique other user)
     */
    private function groupConversations($messages, $currentUserId): Collection
    {
        $grouped = [];

        foreach ($messages as $message) {
            $otherUserId = $message->sender_id === $currentUserId
                ? $message->recipient_id
                : $message->sender_id;

            if (!isset($grouped[$otherUserId])) {
                $grouped[$otherUserId] = [
                    'other_user' => $otherUserId === $message->sender_id
                        ? $message->sender
                        : $message->recipient,
                    'last_message' => $message->content,
                    'last_message_time' => $message->created_at,
                    'is_from_current_user' => $message->sender_id === $currentUserId,
                    'unread_count' => 0,
                ];
            }

            // Count unread messages dari other_user ke current user
            if ($message->sender_id === $otherUserId 
                && $message->recipient_id === $currentUserId 
                && !$message->is_read) {
                $grouped[$otherUserId]['unread_count']++;
            }
        }

        return collect($grouped)
            ->sortByDesc('last_message_time')
            ->values();
    }

    /**
     * Validasi bahwa conversation valid
     * (Member hanya bisa chat dengan coach, Coach dengan member)
     */
    private function validateConversation(User $currentUser, User $otherUser): void
    {
        if ($currentUser->id === $otherUser->id) {
            abort(403, 'Tidak dapat mengirim pesan ke diri sendiri');
        }

        // Member hanya bisa chat dengan coach
        if ($currentUser->role === User::ROLE_MEMBER 
            && $otherUser->role === User::ROLE_MEMBER) {
            abort(403, 'Member hanya dapat berkomunikasi dengan coach');
        }

        // Coach bisa chat dengan member atau coach lain
        // (assumsi: coach bisa saling komunikasi)
    }
}
