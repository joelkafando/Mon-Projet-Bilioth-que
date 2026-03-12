<?php
// database/migrations/2026_02_28_184845_create_05_loans_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')
                  ->constrained('members')
                  ->onDelete('restrict');
            $table->foreignId('book_id')
                  ->constrained('books')
                  ->onDelete('restrict');
            $table->date('borrowed_at');
            $table->date('due_date');
            $table->date('returned_at')->nullable();
            $table->enum('status', ['ongoing', 'returned', 'overdue'])->default('ongoing');
            $table->text('notes')->nullable();
            $table->decimal('penalty_amount', 8, 2)->default(0.00);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};