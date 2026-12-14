<?php
// database/migrations/2024_01_01_000002_create_balance_standards_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('balance_standards', function (Blueprint $table) {
            $table->id();
            $table->string('use_range');
            $table->string('name');
            $table->string('sr_id_no')->unique();
            $table->date('valid_upto');
            $table->string('traceability')->default('TransCal Technologies LLP');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('balance_standards');
    }
};
