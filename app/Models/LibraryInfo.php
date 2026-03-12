<?php
// app/Models/LibraryInfo.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryInfo extends Model
{
    protected $table = 'library_infos';

    protected $fillable = [
        'name',
        'address',
        'city',
        'postal_code',
        'phone',
        'email',
        'latitude',
        'longitude',
        'opening_hours',
        'description',
        'image'
    ];

    protected $casts = [
        'opening_hours' => 'array',
        'latitude' => 'float',
        'longitude' => 'float'
    ];

    /**
     * Vérifier si la bibliothèque est ouverte maintenant
     */
    public function isOpenNow(): bool
    {
        $now = now();
        $day = strtolower($now->format('l')); // monday, tuesday, etc.
        $time = $now->format('H:i');
        
        $hours = $this->opening_hours[$day] ?? null;
        
        if (!$hours || ($hours['closed'] ?? false)) {
            return false;
        }
        
        return $time >= ($hours['open'] ?? '00:00') && $time <= ($hours['close'] ?? '23:59');
    }

    /**
     * Obtenir les horaires formatés en français
     */
    public function getFormattedHoursAttribute(): array
    {
        $days = [
            'monday' => 'Lundi',
            'tuesday' => 'Mardi',
            'wednesday' => 'Mercredi',
            'thursday' => 'Jeudi',
            'friday' => 'Vendredi',
            'saturday' => 'Samedi',
            'sunday' => 'Dimanche'
        ];
        
        $result = [];
        foreach ($days as $en => $fr) {
            $hours = $this->opening_hours[$en] ?? ['closed' => true];
            
            if ($hours['closed'] ?? false) {
                $result[$fr] = 'Fermé';
            } else {
                $result[$fr] = ($hours['open'] ?? '??') . ' - ' . ($hours['close'] ?? '??');
            }
        }
        
        return $result;
    }
}