<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\HealthMetric;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HealthMetricController extends Controller
{
    /**
     * Form input data — bisa dipanggil dengan ?member_id=X
     */
    public function create(Request $request): View
    {
        $members = User::where('role', 'member')
                       ->orderBy('name')
                       ->get();

        $selectedMember = null;
        if ($request->filled('member_id')) {
            $selectedMember = User::where('role', 'member')
                                  ->findOrFail($request->member_id);
        }

        return view('coach.metrics.create', compact('members', 'selectedMember'));
    }

    /**
     * Simpan data — BMI/BMR dihitung otomatis oleh Model boot()
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id'             => ['required', 'exists:users,id'],
            'weight'              => ['required', 'numeric', 'min:20', 'max:300'],
            'body_fat_percentage' => ['nullable', 'numeric', 'min:1', 'max:70'],
            'visceral_fat'        => ['nullable', 'integer', 'min:1', 'max:30'],
            'bone_mass'           => ['nullable', 'numeric', 'min:0.5', 'max:10'],
            'muscle_mass'         => ['nullable', 'numeric', 'min:5', 'max:150'],
            'water_percentage'    => ['nullable', 'numeric', 'min:20', 'max:80'],
            'metabolic_age'       => ['nullable', 'integer', 'min:10', 'max:100'],
            'physical_rating'     => ['nullable',
                                      'in:sangat_baik,baik,cukup,perlu_perbaikan'],
            'notes'               => ['nullable', 'string', 'max:1000'],
            'checked_at'          => ['required', 'date', 'before_or_equal:today'],
        ], [
            'user_id.required'           => 'Pilih member terlebih dahulu.',
            'weight.required'            => 'Berat badan wajib diisi.',
            'weight.numeric'             => 'Berat badan harus berupa angka.',
            'weight.min'                 => 'Berat badan minimal 20 kg.',
            'checked_at.required'        => 'Tanggal pengecekan wajib diisi.',
            'checked_at.before_or_equal' => 'Tanggal tidak boleh melebihi hari ini.',
        ]);

        $member = User::findOrFail($validated['user_id']);
        abort_if($member->isCoach(), 403);

        $metric = HealthMetric::create($validated);

        return redirect()
            ->route('coach.members.show', $member->id)
            ->with('success',
                "Data {$member->name} berhasil disimpan. " .
                "BMI: {$metric->bmi} ({$metric->bmi_status_label})"
            );
    }

    /**
     * Hapus satu record pengecekan
     */
    public function destroy(HealthMetric $healthMetric): RedirectResponse
    {
        $memberId = $healthMetric->user_id;
        $healthMetric->delete();

        return redirect()
            ->route('coach.members.show', $memberId)
            ->with('success', 'Data pengecekan berhasil dihapus.');
    }
}