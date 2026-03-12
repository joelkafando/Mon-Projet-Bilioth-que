<?php
// database/migrations/xxxx_add_digital_fields_to_books_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('external_id')->nullable()->after('id');
            $table->foreignId('provider_id')
                  ->nullable()
                  ->constrained('providers')
                  ->nullOnDelete()
                  ->after('external_id');
            $table->enum('type', ['physical', 'digital'])->default('physical')->after('provider_id');
            $table->timestamp('licence_expiration_date')->nullable()->after('type');
            $table->integer('max_simultaneous_loans')->default(1)->after('licence_expiration_date');
            $table->string('encrypted_file_path')->nullable()->after('max_simultaneous_loans');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropForeign(['provider_id']);
            $table->dropColumn([
                'external_id', 'provider_id', 'type',
                'licence_expiration_date', 'max_simultaneous_loans',
                'encrypted_file_path',
            ]);
        });
    }
};