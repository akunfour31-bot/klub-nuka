<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'questionnaire_id', 'question_text',
        'type', 'options', 'is_required', 'order',
    ];

    protected $casts = [
        'options'     => 'array',
        'is_required' => 'boolean',
    ];

    // ── Relasi ─────────────────────────────────────────────
    public function questionnaire(): BelongsTo
    {
        return $this->belongsTo(Questionnaire::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(QuestionAnswer::class);
    }

    // ── Accessors ──────────────────────────────────────────
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'text'     => 'Isian Teks',
            'radio'    => 'Pilihan Tunggal',
            'checkbox' => 'Pilihan Ganda',
            'scale'    => 'Skala 1–5',
            default    => 'Isian Teks',
        };
    }

    public function getTypeIconAttribute(): string
    {
        return match($this->type) {
            'text'     => 'T',
            'radio'    => '◉',
            'checkbox' => '☑',
            'scale'    => '★',
            default    => 'T',
        };
    }

    /**
     * Statistik jawaban untuk tipe radio/checkbox/scale
     */
    public function getAnswerStats(): array
    {
        $answers = $this->answers()->get();
        $stats   = [];

        if (in_array($this->type, ['radio', 'checkbox'])) {
            $optionCounts = collect($this->options ?? [])->mapWithKeys(fn($o) => [$o => 0])->toArray();

            foreach ($answers as $ans) {
                // radio: answer_text; checkbox: answer_options (json array)
                $chosen = $this->type === 'radio'
                    ? [$ans->answer_text]
                    : ($ans->answer_options ?? []);

                foreach ($chosen as $choice) {
                    if (isset($optionCounts[$choice])) {
                        $optionCounts[$choice]++;
                    }
                }
            }

            $total = $answers->count();
            foreach ($optionCounts as $option => $count) {
                $stats[] = [
                    'label'   => $option,
                    'count'   => $count,
                    'percent' => $total > 0 ? round(($count / $total) * 100) : 0,
                ];
            }

        } elseif ($this->type === 'scale') {
            $counts = array_fill(1, 5, 0);
            $total  = $answers->count();

            foreach ($answers as $ans) {
                $val = (int) $ans->answer_text;
                if ($val >= 1 && $val <= 5) $counts[$val]++;
            }

            $avg = $total > 0
                ? round(array_sum(array_map(fn($v, $k) => $v * $k, $counts, array_keys($counts))) / $total, 1)
                : 0;

            $stats = [
                'counts'  => $counts,
                'average' => $avg,
                'total'   => $total,
            ];

        } else {
            // text — kembalikan semua jawaban
            $stats = $answers->pluck('answer_text')->filter()->values()->toArray();
        }

        return $stats;
    }
}