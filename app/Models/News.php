<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'slug', 'image', 'content',
        'category', 'is_published', 'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    // ══════════════════════════════════════════════════
    // BOOT — Auto generate slug
    // ══════════════════════════════════════════════════

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (News $news) {
            if (empty($news->slug)) {
                $news->slug = static::uniqueSlug($news->title);
            }
        });

        static::updating(function (News $news) {
            if ($news->isDirty('title') && ! $news->isDirty('slug')) {
                $news->slug = static::uniqueSlug($news->title, $news->id);
            }
        });
    }

    private static function uniqueSlug(string $title, ?int $exceptId = null): string
    {
        $base    = Str::slug($title);
        $slug    = $base;
        $counter = 1;

        while (
            static::where('slug', $slug)
                  ->when($exceptId, fn($q) => $q->where('id', '!=', $exceptId))
                  ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    // ══════════════════════════════════════════════════
    // ROUTE MODEL BINDING
    // ══════════════════════════════════════════════════

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ══════════════════════════════════════════════════
    // RELASI
    // ══════════════════════════════════════════════════

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ══════════════════════════════════════════════════
    // SCOPES
    // ══════════════════════════════════════════════════

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                     ->orderBy('published_at', 'desc');
    }

    // ══════════════════════════════════════════════════
    // ACCESSORS
    // ══════════════════════════════════════════════════

    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'info'  => 'Informasi',
            'promo' => 'Promosi',
            'event' => 'Acara',
            'tips'  => 'Tips Kesehatan',
            default => 'Informasi',
        };
    }

    public function getCategoryColorAttribute(): string
    {
        return match($this->category) {
            'info'  => 'chip-green',
            'promo' => 'chip-yellow',
            'event' => 'chip-blue',
            'tips'  => 'chip-teal',
            default => 'chip-green',
        };
    }

    public function getCategoryBgAttribute(): string
    {
        return match($this->category) {
            'info'  => '#3D4A20',
            'promo' => '#B8966E',
            'event' => '#2C6E9E',
            'tips'  => '#2D6A4F',
            default => '#3D4A20',
        };
    }

    public function getExcerptAttribute(): string
    {
        return Str::limit(strip_tags($this->content), 130);
    }

    public function getReadingTimeAttribute(): string
    {
        $words   = str_word_count(strip_tags($this->content));
        $minutes = max(1, (int) ceil($words / 200));
        return $minutes . ' menit baca';
    }
}