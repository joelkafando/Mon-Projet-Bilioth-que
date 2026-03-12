<?php
// database/migrations/create_07_reservations_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')
                  ->constrained('members')
                  ->onDelete('cascade');
            $table->foreignId('book_id')
                  ->constrained('books')
                  ->onDelete('cascade');
            $table->timestamp('reserved_at')->useCurrent();
            $table->timestamp('expires_at')->nullable(); // Rendre nullable ou enlever default
            $table->timestamp('notified_at')->nullable();
            $table->enum('status', ['pending', 'notified', 'fulfilled', 'expired'])
                  ->default('pending');
            $table->timestamps();
            
            // Contrainte d'unicité
            $table->unique(['member_id', 'book_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};