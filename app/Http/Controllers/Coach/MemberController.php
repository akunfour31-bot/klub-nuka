<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    /**
     * Daftar semua member dengan search & filter
     */
    public function index(Request $request): View
    {
        $members = User::where('role', 'member')
            ->with(['healthMetrics' => fn($q) => $q->latest('checked_at')->limit(2)])
            ->when($request->filled('search'), fn($q) =>
                $q->where(fn($q2) =>
                    $q2->where('name',  'like', '%'.$request->search.'%')
                       ->orWhere('email','like', '%'.$request->search.'%')
                       ->orWhere('phone','like', '%'.$request->search.'%')
                ))
            ->orderBy('name')
            ->get();

        // Pisahkan berdasarkan status overdue
        $overdueIds = $members->filter(function ($m) {
            $last = $m->healthMetrics->first();
            if (! $last) return true;
            return Carbon::parse($last->checked_at)->diffInDays(now()) > 7;
        })->pluck('id');

        return view('coach.members.index', compact(
            'members', 'overdueIds'
        ));
    }

    /**
     * Detail member
     */
    public function show(User $user): View
    {
        abort_if($user->isCoach(), 404);

        // Ambil metrics dan urutkan berdasarkan checked_at (tanggal check-up) DESC
        // Secondary sort by created_at DESC untuk maintain newest-first saat tanggal sama
        $metricsDesc = $user->healthMetrics()
                            ->reorder()  // Clear any default ordering from relation
                            ->orderBy('checked_at', 'desc')
                            ->orderBy('created_at', 'desc')  // Secondary sort
                            ->get()
                            ->values();

        $latestMetric   = $metricsDesc->first();
        $previousMetric = $metricsDesc->get(1);

        $weightChange = null;
        $weightTrend  = null;
        if ($latestMetric && $previousMetric) {
            $weightChange = round($latestMetric->weight - $previousMetric->weight, 1);
            $weightTrend  = $weightChange < 0 ? 'down' : ($weightChange > 0 ? 'up' : 'same');
        }

        // Untuk chart, sort by checked_at ASC (timeline progression)
        // Secondary sort by created_at ASC untuk maintain timeline saat tanggal sama
        $metricsForChart = $metricsDesc->sort(function($a, $b) {
            $dateCompare = $a->checked_at->timestamp <=> $b->checked_at->timestamp;
            return $dateCompare !== 0 
                ? $dateCompare 
                : $a->created_at->timestamp <=> $b->created_at->timestamp;
        })->values();
        
        $chartLabels = $metricsForChart
            ->map(fn($m) => $m->checked_at->format('d M'))->values()->toArray();
        $weightData  = $metricsForChart
            ->map(fn($m) => (float) $m->weight)->values()->toArray();
        $fatData     = $metricsForChart
            ->map(fn($m) => $m->body_fat_percentage
                ? (float)$m->body_fat_percentage : null)->values()->toArray();

        return view('coach.members.show', compact(
            'user', 'metricsDesc', 'latestMetric', 'previousMetric',
            'weightChange', 'weightTrend',
            'chartLabels', 'weightData', 'fatData'
        ));
    }

    /**
     * Form edit member
     */
    public function edit(User $user): View
    {
        abort_if($user->isCoach(), 404);

        return view('coach.members.edit', compact('user'));
    }

    /**
     * Update data member
     */
    public function update(Request $request, User $user)
    {
        abort_if($user->isCoach(), 404);

        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'phone'      => ['nullable', 'string', 'max:20'],
            'birth_date' => ['nullable', 'date'],
            'gender'     => ['nullable', 'in:male,female'],
            'height'     => ['nullable', 'numeric', 'min:0'],
        ]);

        $user->update($validated);

        return redirect()->route('coach.members.show', $user->id)
                         ->with('success', 'Data member berhasil diperbarui.');
    }

    /**
     * Hapus member dan data kesehatan terkait
     */
    public function destroy(User $user)
    {
        abort_if($user->isCoach(), 404);

        $user->delete();

        return redirect()->route('coach.members.index')
                         ->with('success', 'Member berhasil dihapus.');
    }
}