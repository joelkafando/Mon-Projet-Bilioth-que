<?php
// app/Http/Controllers/LibraryInfoController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LibraryInfoController extends Controller
{
    public function index()
    {
        // Informations statiques de la bibliothèque
        $library = [
            'name' => 'Bibliothèque Universitaire',
            'address' => '123 Rue de l\'Université',
            'city' => 'Ouagadougou',
            'phone' => '+226 25 00 00 00',
            'email' => 'contact@bibliotheque.bf',
            'hours' => [
                'Lundi - Vendredi' => '08:00 - 18:00',
                'Samedi' => '09:00 - 13:00',
                'Dimanche' => 'Fermé'
            ]
        ];

        return view('library.info', compact('library'));
    }

    public function edit()
    {
        return view('admin.library.edit');
    }

    public function update(Request $request)
    {
        // Logique pour mettre à jour les infos
        return redirect()->route('admin.library.edit')
            ->with('success', 'Informations mises à jour');
    }
}