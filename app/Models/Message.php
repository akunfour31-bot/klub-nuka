<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'recipient_id',
        'content',
        'is_read',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'read_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    // ══════════════════════════════════════════════════════════
    // RELASI
    // ══════════════════════════════════════════════════════════

    /**
     * Pengirim pesan
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Penerima pesan
     */
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    // ══════════════════════════════════════════════════════════
    // SCOPES
    // ══════════════════════════════════════════════════════════

    /**
     * Ambil pesan yang belum dibaca
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Ambil percakapan antara dua user
     */
    public function scopeConversation($query, $user1Id, $user2Id)
    {
        return $query->where(function ($q) use ($user1Id, $user2Id) {
            $q->where([
                ['sender_id', '=', $user1Id],
                ['recipient_id', '=', $user2Id],
            ])->orWhere([
                ['sender_id', '=', $user2Id],
                ['recipient_id', '=', $user1Id],
            ]);
        })->orderBy('created_at', 'asc');
    }

    /**
     * Ambil pesan untuk user tertentu (inbox)
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('recipient_id', $userId)->orderBy('created_at', 'desc');
    }

    // ══════════════════════════════════════════════════════════
    // METHODS
    // ══════════════════════════════════════════════════════════

    /**
     * Tandai pesan sebagai dibaca
     */
    public function markAsRead(): void
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    /**
     * Format waktu pesan (relative time)
     */
    public function getFormattedTimeAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }
}
