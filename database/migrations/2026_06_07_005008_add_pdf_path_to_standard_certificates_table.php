<?php
// database/migrations/2026_06_07_000001_add_pdf_path_to_standard_certificates_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('standard_certificates', function (Blueprint $table) {
            $table->string('pdf_path')->nullable()->after('remarks');
            $table->string('original_filename')->nullable()->after('pdf_path');
        });
    }

    public function down(): void
    {
        Schema::table('standard_certificates', function (Blueprint $table) {
            $table->dropColumn(['pdf_path', 'original_filename']);
        });
    }
};
