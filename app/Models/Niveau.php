<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Niveau extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'price',
        'description',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'order' => 'integer',
        ];
    }

    // ──────────────────────────────────────────────
    // Accesseurs
    // ──────────────────────────────────────────────

    /**
     * Alias de price — utilisé dans les vues Blade via $niveau->price
     */
    public function getTarifAttribute(): int
    {
        return $this->price;
    }

    /**
     * Montant formaté en FCFA — utilisé via $niveau->formatted_price
     */
    public function getFormattedTarifAttribute(): string
    {
        return number_format($this->price, 0, ',', ' ') . ' FCFA';
    }

    /**
     * Ancien accesseur conservé pour compatibilité
     */
    public function getTarifFormatAttribute(): string
    {
        return $this->formatted_price;
    }

    // ──────────────────────────────────────────────
    // Scopes
    // ──────────────────────────────────────────────

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    // ──────────────────────────────────────────────
    // Relations
    // ──────────────────────────────────────────────

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
}
