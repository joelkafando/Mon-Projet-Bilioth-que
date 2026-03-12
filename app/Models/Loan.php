<?php
// app/Models/Loan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Loan extends Model
{
    use HasFactory;

    protected $table = 'loans';

    protected $fillable = [
        'member_id', 'book_id', 'borrowed_at',
        'due_date', 'returned_at', 'status',
        'notes', 'penalty_amount',
    ];

    protected $casts = [
        'borrowed_at'    => 'date',
        'due_date'       => 'date',
        'returned_at'    => 'date',
        'penalty_amount' => 'decimal:2',
    ];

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

    public function isOverdue(): bool
    {
        return !$this->returned_at && Carbon::now()->gt($this->due_date);
    }

    public function isReturned(): bool
    {
        return !is_null($this->returned_at);
    }

    public function isOngoing(): bool
    {
        return $this->status === 'ongoing' && !$this->returned_at;
    }

    public function getDaysRemainingAttribute(): int
    {
        if ($this->isReturned()) return 0;
        return max(0, Carbon::now()->diffInDays($this->due_date, false));
    }

    public function calculatePenalty(): float
    {
        if ($this->returned_at && $this->returned_at->lte($this->due_date)) {
            return 0.00;
        }

        $lateDays = $this->returned_at
            ? $this->returned_at->diffInDays($this->due_date, false)
            : Carbon::now()->diffInDays($this->due_date, false);

        if ($lateDays <= 0) return 0.00;

        return $lateDays * 100;
    }

    public function markAsReturned(): void
    {
        $this->returned_at    = Carbon::now();
        $this->status         = 'returned';
        $this->penalty_amount = $this->calculatePenalty();

        if ($this->penalty_amount > 0) {
            $this->member->incrementLateCount();
        }

        $this->save();
        $this->book->incrementAvailableCopies();
        $this->checkAndNotifyReservations();
    }

    public function markAsOverdue(): void
    {
        if ($this->isOverdue() && $this->status !== 'overdue') {
            $this->status = 'overdue';
            $this->save();
            $this->member->incrementLateCount();
        }
    }

    private function checkAndNotifyReservations(): void
    {
        $nextReservation = $this->book->getNextReservationAttribute();
        if ($nextReservation) {
            $nextReservation->update([
                'status'       => 'notified',
                'notified_at'  => Carbon::now(),
            ]);
        }
    }
}