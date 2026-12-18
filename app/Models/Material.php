<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Material extends Model
{
    use HasFactory;

    public const TYPES = [
        'paper' => 'باست بيبر',
        'slides' => 'سلايدات',
        'worksheet' => 'شيت',
        'quiz' => 'كويز',
        'code' => 'كود',
        'zip' => 'ملفات',
    ];

    protected $fillable = [
        'course_id',
        'lesson_id',
        'title',
        'slug',
        'type',
        'track',
        'exam_session',
        'paper',
        'size_label',
        'file_path',
        'is_public',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_public' => 'bool',
            'sort_order' => 'integer',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Icon label used by the .row component (PDF / PPTX / QUIZ / ZIP).
     */
    public function iconLabel(): string
    {
        return match ($this->type) {
            'paper' => 'PDF',
            'slides' => 'PPTX',
            'worksheet' => 'PDF',
            'quiz' => 'QUIZ',
            'code' => 'ZIP',
            default => strtoupper(substr((string) $this->type, 0, 4)),
        };
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
