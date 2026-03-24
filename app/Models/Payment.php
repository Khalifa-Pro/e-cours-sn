<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    const STATUS_PENDING   = 'pending';
    const STATUS_VALIDATED = 'validated';
    const STATUS_REJECTED  = 'rejected';

    const OPERATOR_WAVE   = 'wave';
    const OPERATOR_ORANGE = 'orange';
    const OPERATOR_MIXX   = 'mixx';

    protected $fillable = [
        'user_id',
        'niveau_id',
        'operator',          // wave | orange | mixx
        'amount',
        'transaction_id',
        'proof_path',        // Chemin de la preuve de paiement
        'status',            // pending | validated | rejected
        'rejection_reason',
        'validated_at',
        'validated_by',      // admin user_id
    ];

    protected function casts(): array
    {
        return [
            'amount'       => 'integer',
            'validated_at' => 'datetime',
        ];
    }

    // ──────────────────────────────────────────────
    // Relations
    // ──────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function niveau(): BelongsTo
    {
        return $this->belongsTo(Niveau::class);
    }

    public function validatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    // ──────────────────────────────────────────────
    // Accesseurs
    // ──────────────────────────────────────────────

    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount, 0, ',', ' ') . ' FCFA';
    }

    public function getOperatorLabelAttribute(): string
    {
        return match ($this->operator) {
            self::OPERATOR_WAVE   => 'Wave',
            self::OPERATOR_ORANGE => 'Orange Money',
            self::OPERATOR_MIXX   => 'Mixx by Yas',
            default               => ucfirst($this->operator),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING   => 'En attente',
            self::STATUS_VALIDATED => 'Validé',
            self::STATUS_REJECTED  => 'Rejeté',
            default                => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING   => 'warning',
            self::STATUS_VALIDATED => 'success',
            self::STATUS_REJECTED  => 'destructive',
            default                => 'muted',
        };
    }

    public function getProofUrlAttribute(): ?string
    {
        return $this->proof_path
            ? \Illuminate\Support\Facades\Storage::url($this->proof_path)
            : null;
    }

    // ──────────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────────

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isValidated(): bool
    {
        return $this->status === self::STATUS_VALIDATED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeValidated($query)
    {
        return $query->where('status', self::STATUS_VALIDATED);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }
}
