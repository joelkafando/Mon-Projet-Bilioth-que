<?php
// app/Models/Reservation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Reservation extends Model
{
    use HasFactory;

    protected $table = 'reservations';

    protected $fillable = [
        'member_id', 'book_id', 'reserved_at',
        'expires_at', 'notified_at', 'status',
    ];

    protected $casts = [
        'reserved_at'  => 'datetime',
        'expires_at'   => 'datetime',
        'notified_at'  => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($reservation) {
            if (!$reservation->expires_at) {
                $reservation->expires_at = Carbon::now()->addDays(7);
            }
        });
    }

    // ─── Relations ────────────────────────────────────────────────

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    // ─── Helpers ──────────────────────────────────────────────────

    public function isExpired(): bool
    {
        return Carbon::now()->gt($this->expires_at);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isNotified(): bool
    {
        return $this->status === 'notified';
    }

    public function canBeFulfilled(): bool
    {
        return $this->isNotified() && !$this->isExpired() && $this->book->isAvailable();
    }

    public function fulfill(): bool
    {
        if (!$this->canBeFulfilled()) return false;
        $this->update(['status' => 'fulfilled']);
        return true;
    }

    public function expire(): void
    {
        $this->update(['status' => 'expired']);
    }
}