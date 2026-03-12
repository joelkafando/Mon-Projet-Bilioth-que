<?php
// app/Models/Member.php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Member extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'members';

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'address',
        'role', 'status', 'late_count', 'email_verified_at',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'late_count'        => 'integer',
    ];

    // ─── Relations ────────────────────────────────────────────────

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function activeLoans(): HasMany
    {
        return $this->hasMany(Loan::class)->whereIn('status', ['ongoing', 'overdue']);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function activeReservations(): HasMany
    {
        return $this->hasMany(Reservation::class)
                    ->whereIn('status', ['pending', 'notified']);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoriteBooks()
    {
        return $this->belongsToMany(Book::class, 'favorites')->withTimestamps();
    }

    public function digitalLoans(): HasMany
    {
        return $this->hasMany(DigitalLoan::class);
    }

    public function activeDigitalLoans(): HasMany
    {
        return $this->hasMany(DigitalLoan::class)
                    ->where('is_active', true)
                    ->where('expires_at', '>', now());
    }

    // ─── Helpers ──────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    public function canBorrow(): bool
    {
        if ($this->isSuspended()) return false;
        if ($this->activeLoans()->count() >= 5) return false;
        return true;
    }

    public function canBorrowDigital(): bool
    {
        if ($this->isSuspended()) return false;
        if ($this->activeDigitalLoans()->count() >= 3) return false;
        return true;
    }

    public function incrementLateCount(): void
    {
        $this->increment('late_count');
        if ($this->late_count >= 3) {
            $this->update(['status' => 'suspended']);
        }
    }

    public function getActiveLoansCountAttribute(): int
    {
        return $this->activeLoans()->count();
    }

    public function getActiveReservationsCountAttribute(): int
    {
        return $this->activeReservations()->count();
    }
}