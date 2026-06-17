<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthMetric extends Model
{
    use HasFactory;

    // ── Mass Assignable ───────────────────────────────────────
    protected $fillable = [
        'user_id',
        'weight',
        'body_fat_percentage',
        'visceral_fat',
        'bone_mass',
        'muscle_mass',
        'water_percentage',
        'metabolic_age',
        'physical_rating',
        'bmi',
        'bmi_status',
        'bmr',
        'notes',
        'checked_at',
    ];

    // ── Cast Tipe Data ────────────────────────────────────────
    protected $casts = [
        'checked_at'          => 'date',
        'weight'              => 'decimal:2',
        'body_fat_percentage' => 'decimal:2',
        'bone_mass'           => 'decimal:2',
        'muscle_mass'         => 'decimal:2',
        'water_percentage'    => 'decimal:2',
        'bmi'                 => 'decimal:2',
        'bmr'                 => 'decimal:2',
    ];

    // ══════════════════════════════════════════════════════════
    // BOOT — Kalkulasi Otomatis saat Simpan
    // ══════════════════════════════════════════════════════════

    protected static function boot(): void
    {
        parent::boot();

        // Sebelum menyimpan: hitung BMI, status BMI, dan BMR
        static::saving(function (HealthMetric $metric) {
            $user = $metric->user ?? User::find($metric->user_id);

            if ($user && $user->height > 0) {
                // ── Hitung BMI ────────────────────────────────
                $heightM = $user->height / 100;
                $bmi     = round($metric->weight / ($heightM * $heightM), 2);
                $metric->bmi = $bmi;

                // ── Tentukan Status BMI (Klasifikasi Asia) ────
                $metric->bmi_status = match(true) {
                    $bmi < 18.5  => 'kurus',
                    $bmi <= 22.9 => 'normal',
                    $bmi <= 27.4 => 'overweight',
                    default      => 'obesitas',
                };

                // ── Hitung BMR (Mifflin-St Jeor) ──────────────
                if ($user->birth_date) {
                    $age = $user->age;
                    $w   = (float) $metric->weight;
                    $h   = (float) $user->height;

                    $bmr = (10 * $w) + (6.25 * $h) - (5 * $age);
                    $bmr += $user->gender === 'male' ? 5 : -161;

                    $metric->bmr = round($bmr, 2);
                }
            }
        });
    }

    // ══════════════════════════════════════════════════════════
    // RELASI
    // ══════════════════════════════════════════════════════════

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ══════════════════════════════════════════════════════════
    // ACCESSOR
    // ══════════════════════════════════════════════════════════

    /**
     * Label status BMI dalam Bahasa Indonesia.
     */
    public function getBmiStatusLabelAttribute(): string
    {
        return match($this->bmi_status) {
            'kurus'      => 'Kurus',
            'normal'     => 'Normal',
            'overweight' => 'Overweight',
            'obesitas'   => 'Obesitas',
            default      => '-',
        };
    }

    /**
     * Warna chip berdasarkan status BMI (untuk Tailwind CSS).
     */
    public function getBmiStatusColorAttribute(): string
    {
        return match($this->bmi_status) {
            'normal'     => 'chip-green',
            'overweight' => 'chip-yellow',
            'obesitas'   => 'chip-red',
            'kurus'      => 'chip-yellow',
            default      => 'chip-yellow',
        };
    }

    /**
     * Label physical rating dalam Bahasa Indonesia.
     */
    public function getPhysicalRatingLabelAttribute(): string
    {
        return match($this->physical_rating) {
            'sangat_baik'      => 'Sangat Baik',
            'baik'             => 'Baik',
            'cukup'            => 'Cukup',
            'perlu_perbaikan'  => 'Perlu Perbaikan',
            default            => '-',
        };
    }
}