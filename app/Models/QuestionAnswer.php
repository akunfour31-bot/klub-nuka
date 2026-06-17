<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'response_id', 'question_id',
        'answer_text', 'answer_options',
    ];

    protected $casts = [
        'answer_options' => 'array',
    ];

    public function response(): BelongsTo
    {
        return $this->belongsTo(QuestionnaireResponse::class, 'response_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * Tampilkan jawaban sebagai string yang bisa dibaca
     */
    public function getDisplayAnswerAttribute(): string
    {
        if ($this->answer_options) {
            return implode(', ', $this->answer_options);
        }
        return $this->answer_text ?? '—';
    }
}