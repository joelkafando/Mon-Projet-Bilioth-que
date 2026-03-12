<?php
// app/Models/Provider.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;

class Provider extends Model
{
    protected $fillable = [
        'name', 'base_url', 'api_key_encrypted',
        'status', 'sync_frequency_hours', 'last_sync_at',
    ];

    protected $casts = [
        'last_sync_at' => 'datetime',
    ];

    // ─── Accesseur / Mutateur clé API chiffrée ────────────────────

    public function getApiKeyAttribute(): string
    {
        return Crypt::decryptString($this->api_key_encrypted);
    }

    public function setApiKeyAttribute(string $value): void
    {
        $this->api_key_encrypted = Crypt::encryptString($value);
    }

    // ─── Relations ────────────────────────────────────────────────

    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }

    // ─── Helpers ──────────────────────────────────────────────────

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function needsSync(): bool
    {
        if (!$this->last_sync_at) return true;
        return $this->last_sync_at->addHours($this->sync_frequency_hours)->isPast();
    }

    public function getBooksCountAttribute(): int
    {
        return $this->books()->count();
    }
}