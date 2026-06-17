<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Semua member aktif
        $members = User::where('role', 'member')
                       ->with(['healthMetrics' => fn($q) => $q->latest('checked_at')->limit(1)])
                       ->get();

        // Member yang belum timbang > 7 hari
        $overdue = $members->filter(function ($member) {
            $last = $member->healthMetrics->first();
            if (! $last) return true;
            return Carbon::parse($last->checked_at)->diffInDays(now()) > 7;
        });

        $totalMembers    = $members->count();
        $checkedThisWeek = $members->filter(function ($member) {
            $last = $member->healthMetrics->first();
            if (! $last) return false;
            return Carbon::parse($last->checked_at)->gte(now()->startOfWeek());
        })->count();

        return view('coach.dashboard', compact(
            'members', 'overdue', 'totalMembers', 'checkedThisWeek'
        ));
    }
}