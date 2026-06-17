<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // ── Konstanta Role ────────────────────────────────────────
    const ROLE_COACH  = 'coach';
    const ROLE_MEMBER = 'member';

    // ── Mass Assignable ───────────────────────────────────────
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'birth_date',
        'gender',
        'height',
        'profile_photo',
        'role',
    ];

    // ── Hidden dari JSON ──────────────────────────────────────
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // ── Cast Tipe Data ────────────────────────────────────────
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'birth_date'        => 'date',
            'password'          => 'hashed',
            'height'            => 'decimal:2',
        ];
    }

    // ══════════════════════════════════════════════════════════
    // RELASI
    // ══════════════════════════════════════════════════════════

    /**
     * Semua data kesehatan milik member ini,
     * diurutkan dari yang terbaru (diinput).
     */
    public function healthMetrics(): HasMany
    {
        return $this->hasMany(HealthMetric::class)
                    ->latest('created_at');
    }

    /**
     * Data kesehatan terbaru (1 record) berdasarkan waktu input.
     */
    public function latestMetric(): HasMany
    {
        return $this->hasMany(HealthMetric::class)
                    ->latest('created_at')
                    ->limit(1);
    }

    /**
     * Semua pesan yang dikirim user ini
     */
    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id')
                    ->orderBy('created_at', 'desc');
    }

    /**
     * Semua pesan yang diterima user ini
     */
    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'recipient_id')
                    ->orderBy('created_at', 'desc');
    }

    /**
     * Jumlah pesan yang belum dibaca
     */
    public function getUnreadMessagesCountAttribute(): int
    {
        return $this->receivedMessages()
                    ->where('is_read', false)
                    ->count();
    }

    // ══════════════════════════════════════════════════════════
    // HELPER METHODS — CEK ROLE
    // ══════════════════════════════════════════════════════════

    public function isCoach(): bool
    {
        return $this->role === self::ROLE_COACH;
    }

    public function isMember(): bool
    {
        return $this->role === self::ROLE_MEMBER;
    }

    // ══════════════════════════════════════════════════════════
    // ACCESSOR — Data Turunan
    // ══════════════════════════════════════════════════════════

    /**
     * Usia berdasarkan tanggal lahir.
     */
    public function getAgeAttribute(): ?int
    {
        return $this->birth_date
            ? Carbon::parse($this->birth_date)->age
            : null;
    }

    /**
     * Jenis kelamin dalam Bahasa Indonesia.
     */
    public function getGenderLabelAttribute(): string
    {
        return match($this->gender) {
            'male'   => 'Laki-laki',
            'female' => 'Perempuan',
            default  => '-',
        };
    }

    /**
     * URL foto profil (fallback ke inisial jika belum ada).
     */
    public function getProfilePhotoUrlAttribute(): ?string
    {
        return $this->profile_photo
            ? asset('storage/' . $this->profile_photo)
            : null;
    }

    /**
     * Inisial nama untuk avatar.
     */
    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name);
        if (count($words) >= 2) {
            return strtoupper($words[0][0] . $words[1][0]);
        }
        return strtoupper(substr($this->name, 0, 2));
    }
}