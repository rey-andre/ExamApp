<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_session_id',
        'question_id',
        'answer',
    ];

    /**
     * Get the exam session that owns the answer.
     */
    public function examSession(): BelongsTo
    {
        return $this->belongsTo(ExamSession::class);
    }

    /**
     * Get the question for this answer.
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * Check if answer is correct.
     */
    public function isCorrect(): bool
    {
        if ($this->question->isEssay()) {
            return false; // Essays need manual grading
        }

        return strtolower(trim($this->answer)) === strtolower(trim($this->question->correct_answer));
    }
}
