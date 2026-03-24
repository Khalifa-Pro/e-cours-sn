<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = ['slug', 'name', 'icon', 'color'];

    // ──────────────────────────────────────────────
    // Relations
    // ──────────────────────────────────────────────

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    // ──────────────────────────────────────────────
    // Accesseurs
    // ──────────────────────────────────────────────

    public function getCourseCountAttribute(): int
    {
        return $this->courses()->published()->count();
    }
}
