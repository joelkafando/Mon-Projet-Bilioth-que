<?php
// app/Models/Category.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    // ─── Relations ────────────────────────────────────────────────

    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }

    // ─── Helpers ──────────────────────────────────────────────────

    public function getBooksCountAttribute(): int
    {
        return $this->books()->count();
    }

    public function getAvailableBooksCountAttribute(): int
    {
        return $this->books()->where('available_copies', '>', 0)->count();
    }

    public function getDigitalBooksCountAttribute(): int
    {
        return $this->books()->where('type', 'digital')->count();
    }
}