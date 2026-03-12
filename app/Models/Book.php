<?php
// app/Models/Book.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Provider;
use App\Models\DigitalLoan;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'author', 'isbn', 'category_id',
        'description', 'published_year', 'publisher', 'cover_image',
        'total_copies', 'available_copies',
        // Champs numériques
        'external_id', 'provider_id', 'type',
        'licence_expiration_date', 'max_simultaneous_loans',
        'encrypted_file_path',
        'external_url', 'is_external', // 👈 AJOUTÉ ICI
    ];

    protected $casts = [
        'published_year'          => 'integer',
        'total_copies'            => 'integer',
        'available_copies'        => 'integer',
        'max_simultaneous_loans'  => 'integer',
        'licence_expiration_date' => 'datetime',
        'is_external'             => 'boolean', // 👈 AJOUTÉ
    ];

    // ─── Relations ───────────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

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

    public function favoritedBy(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function membersWhoFavorited()
    {
        return $this->belongsToMany(Member::class, 'favorites')->withTimestamps();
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

    public function digitalLoan(): HasOne
    {
        return $this->hasOne(DigitalLoan::class)
                    ->where('is_active', true)
                    ->where('expires_at', '>', now());
    }

    // ─── Helpers physiques ────────────────────────────────────────

    public function isAvailable(): bool
    {
        return $this->available_copies > 0;
    }

    public function isPhysical(): bool
    {
        return $this->type === 'physical';
    }

    public function hasReservations(): bool
    {
        return $this->activeReservations()->exists();
    }

    public function getReservationsCountAttribute(): int
    {
        return $this->activeReservations()->count();
    }

    public function getNextReservationAttribute()
    {
        return $this->activeReservations()->orderBy('reserved_at')->first();
    }

    public function decrementAvailableCopies(): bool
    {
        if ($this->available_copies > 0) {
            $this->decrement('available_copies');
            return true;
        }
        return false;
    }

    public function incrementAvailableCopies(): void
    {
        if ($this->available_copies < $this->total_copies) {
            $this->increment('available_copies');
        }
    }

    public function canBeReservedBy(Member $member): bool
    {
        $alreadyReserved = $this->activeReservations()
                                ->where('member_id', $member->id)
                                ->exists();
        return !$alreadyReserved && !$this->isAvailable();
    }

    // ─── Helpers numériques ───────────────────────────────────────

    public function isDigital(): bool
    {
        return $this->type === 'digital';
    }

    public function isLicenceValid(): bool
    {
        if (!$this->licence_expiration_date) return true;
        return $this->licence_expiration_date->isFuture();
    }

    public function activeDigitalLoansCount(): int
    {
        return $this->activeDigitalLoans()->count();
    }

    public function canBorrowDigital(): bool
    {
        return $this->isDigital()
            && $this->isLicenceValid()
            && $this->activeDigitalLoansCount() < $this->max_simultaneous_loans;
    }

    // ─── Nouveaux helpers pour les URLs externes ──────────────────

    /**
     * Vérifie si le livre provient d'une source externe (URL)
     */
    public function isExternal(): bool
    {
        return $this->is_external;
    }

    /**
     * Retourne l'URL externe du livre
     */
    public function getExternalUrlAttribute($value)
    {
        return $value;
    }

    /**
     * Vérifie si le contenu du livre est accessible
     */
    public function canDownload(): bool
    {
        if ($this->isExternal()) {
            // Pour une URL externe, on vérifie juste que l'URL est valide
            return !empty($this->external_url);
        }
        
        // Pour un fichier uploadé, vérifier qu'il existe
        return !empty($this->encrypted_file_path);
    }

    /**
     * Retourne le type de source (pour l'affichage)
     */
    public function getSourceTypeLabelAttribute(): string
    {
        if ($this->isExternal()) {
            return 'Lien externe';
        }
        return 'Fichier uploadé';
    }

    /**
     * Vérifie si l'URL externe est accessible
     */
    public function isExternalUrlAccessible(): bool
    {
        if (!$this->isExternal() || empty($this->external_url)) {
            return false;
        }

        try {
            $headers = get_headers($this->external_url, 1);
            return strpos($headers[0], '200') !== false;
        } catch (\Exception $e) {
            return false;
        }
    }
}