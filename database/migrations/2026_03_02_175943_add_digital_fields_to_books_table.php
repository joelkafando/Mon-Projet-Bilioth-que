<?php
// database/migrations/xxxx_add_pdf_fields_to_books_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('file_path')->nullable()->after('encrypted_file_path');
            $table->string('file_type', 50)->nullable()->after('file_path');
            $table->integer('file_size')->nullable()->after('file_type'); // en bytes
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'file_type', 'file_size']);
        });
    }
};