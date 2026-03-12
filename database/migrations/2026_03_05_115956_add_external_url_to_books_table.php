<?php
// database/migrations/xxxx_add_external_url_to_books_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('external_url')->nullable()->after('encrypted_file_path');
            $table->boolean('is_external')->default(false)->after('external_url');
            // Pour distinguer upload vs URL
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['external_url', 'is_external']);
        });
    }
};