<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // ──────────────────────────────────────────────
    // Constantes de rôles
    // ──────────────────────────────────────────────

    const ROLE_STUDENT = 'student';
    const ROLE_TEACHER = 'teacher';
    const ROLE_ADMIN   = 'admin';

    // ──────────────────────────────────────────────
    // Attributs
    // ──────────────────────────────────────────────

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'password',
        'role',
        'niveau_id',
        'payment_status',
        'avatar',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // ──────────────────────────────────────────────
    // Relations
    // ──────────────────────────────────────────────

    public function niveau(): BelongsTo
    {
        return $this->belongsTo(Niveau::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    // ──────────────────────────────────────────────
    // Accesseurs
    // ──────────────────────────────────────────────

    /**
     * Nom complet : "Prénom Nom"
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    /**
     * Initiales pour les avatars (ex: FD pour Fatou Diop)
     */
    public function getInitialsAttribute(): string
    {
        $first = mb_substr($this->first_name, 0, 1);
        $last  = mb_substr($this->last_name,  0, 1);

        return mb_strtoupper($first . $last);
    }

    // ──────────────────────────────────────────────
    // Méthodes de vérification du rôle
    // ──────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isTeacher(): bool
    {
        return $this->role === self::ROLE_TEACHER;
    }

    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    /**
     * Vérifie si l'utilisateur possède l'un des rôles donnés.
     * Utilisé par RoleMiddleware.
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    // ──────────────────────────────────────────────
    // Méthodes de vérification du paiement
    // ──────────────────────────────────────────────

    public function isPaymentValidated(): bool
    {
        return $this->payment_status === 'validated';
    }

    public function isPaymentPending(): bool
    {
        return $this->payment_status === 'pending';
    }

    public function isPaymentRejected(): bool
    {
        return $this->payment_status === 'rejected';
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    public function scopeStudents($query)
    {
        return $query->where('role', self::ROLE_STUDENT);
    }

    public function scopeTeachers($query)
    {
        return $query->where('role', self::ROLE_TEACHER);
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', self::ROLE_ADMIN);
    }
}
