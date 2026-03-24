<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Course extends Model
{
    use HasFactory;

    const TYPE_PDF   = 'pdf';
    const TYPE_VIDEO = 'video';
    const TYPE_LIVE  = 'live';

    const STATUS_DRAFT     = 'draft';
    const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'title',
        'description',
        'type',       // pdf | video | live
        'status',     // draft | published
        'subject_id',
        'niveau_id',
        'teacher_id',
        'scheduled_at',    // Pour les sessions live
        'duration',        // ex: "1h30"
        'meet_link',       // Lien Google Meet
        'video_url',       // URL vidéo externe
        'pdf_path',        // Chemin du fichier PDF stocké
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
        ];
    }

    // ──────────────────────────────────────────────
    // Relations
    // ──────────────────────────────────────────────

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function niveau(): BelongsTo
    {
        return $this->belongsTo(Niveau::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // ──────────────────────────────────────────────
    // Accesseurs
    // ──────────────────────────────────────────────

    public function getPdfUrlAttribute(): ?string
    {
        return $this->pdf_path ? Storage::url($this->pdf_path) : null;
    }

    public function getTypeIconAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_PDF   => '📄',
            self::TYPE_VIDEO => '🎬',
            self::TYPE_LIVE  => '📡',
            default          => '📚',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_PDF   => 'PDF',
            self::TYPE_VIDEO => 'Vidéo',
            self::TYPE_LIVE  => 'Session Live',
            default          => 'Cours',
        };
    }

    public function isLive(): bool
    {
        return $this->type === self::TYPE_LIVE;
    }

    public function isPdf(): bool
    {
        return $this->type === self::TYPE_PDF;
    }

    public function isVideo(): bool
    {
        return $this->type === self::TYPE_VIDEO;
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    public function scopeUpcomingLive($query)
    {
        return $query->where('type', self::TYPE_LIVE)
                    ->whereNotNull('scheduled_at')
                    ->where('scheduled_at', '>=', now())
                    ->orderBy('scheduled_at');
    }

    public function scopeForSubject($query, int $subjectId)
    {
        return $query->where('subject_id', $subjectId);
    }

    public function scopeForTeacher($query, int $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }
}
