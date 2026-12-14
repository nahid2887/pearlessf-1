<?php
// database/migrations/2024_01_01_000003_create_standard_weight_details_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standard_weight_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balance_standard_id')->constrained('balance_standards')->onDelete('cascade');
            $table->string('identifier');
            $table->decimal('weight', 20, 6);
            $table->string('weight_unit')->default('mg');
            $table->decimal('std_value_current', 20, 10)->nullable();
            $table->decimal('std_unc_current', 20, 10)->nullable();
            $table->decimal('std_value_previous', 20, 10)->nullable();
            $table->decimal('drift', 20, 10)->nullable();
            $table->string('class')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index('balance_standard_id');
            $table->index('identifier');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standard_weight_details');
    }
};
