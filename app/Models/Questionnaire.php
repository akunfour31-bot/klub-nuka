<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Questionnaire extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'description',
        'is_active', 'closes_at',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'closes_at'  => 'datetime',
    ];

    // ── Relasi ─────────────────────────────────────────────
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    public function responses(): HasMany
    {
        return $this->hasMany(QuestionnaireResponse::class);
    }

    // ── Scopes ─────────────────────────────────────────────
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where(fn($q) =>
                         $q->whereNull('closes_at')
                           ->orWhere('closes_at', '>', now())
                     );
    }

    // ── Accessors ──────────────────────────────────────────
    public function getIsExpiredAttribute(): bool
    {
        return $this->closes_at && $this->closes_at->isPast();
    }

    public function getIsOpenAttribute(): bool
    {
        return $this->is_active && ! $this->is_expired;
    }

    public function getResponseCountAttribute(): int
    {
        return $this->responses()->count();
    }

    public function getStatusLabelAttribute(): string
    {
        if (! $this->is_active) return 'Nonaktif';
        if ($this->is_expired)  return 'Ditutup';
        return 'Aktif';
    }

    public function getStatusColorAttribute(): string
    {
        if (! $this->is_active) return 'chip-yellow';
        if ($this->is_expired)  return 'chip-red';
        return 'chip-green';
    }

    /**
     * Cek apakah member tertentu sudah mengisi
     */
    public function hasBeenAnsweredBy(int $userId): bool
    {
        return $this->responses()->where('user_id', $userId)->exists();
    }
}