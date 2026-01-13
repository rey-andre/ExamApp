<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProctoringLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_session_id',
        'incident_type',
        'detected_at',
        'snapshot_path',
    ];

    protected function casts(): array
    {
        return [
            'detected_at' => 'datetime',
        ];
    }

    /**
     * Get the exam session that owns the log.
     */
    public function examSession(): BelongsTo
    {
        return $this->belongsTo(ExamSession::class);
    }

    /**
     * Check if incident is no face.
     */
    public function isNoFace(): bool
    {
        return $this->incident_type === 'no_face';
    }

    /**
     * Check if incident is multiple faces.
     */
    public function isMultipleFaces(): bool
    {
        return $this->incident_type === 'multiple_faces';
    }
}
