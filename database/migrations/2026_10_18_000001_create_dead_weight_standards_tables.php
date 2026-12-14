<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dead_weight_standards', function (Blueprint $table) {
            $table->id();
            $table->string('use_range');
            $table->string('name');
            $table->string('sr_id_no')->unique();
            $table->string('class')->nullable();
            $table->date('valid_upto');
            $table->string('traceability')->default('TransCal Technologies LLP,Bengaluru');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('dead_weight_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dead_weight_standard_id')->constrained('dead_weight_standards')->onDelete('cascade');
            $table->string('identifier');
            $table->decimal('denomination', 20, 6)->nullable();
            $table->decimal('weight', 20, 6);
            $table->string('weight_unit')->default('g');
            $table->string('lc_std_balance')->nullable();
            $table->decimal('std_value_current', 20, 10)->nullable();
            $table->decimal('std_unc_current', 20, 10)->nullable();
            $table->decimal('std_value_previous', 20, 10)->nullable();
            $table->decimal('drift', 20, 10)->nullable();
            $table->string('class')->nullable();
            $table->string('sr_id')->nullable();
            $table->string('cmc')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index('dead_weight_standard_id');
            $table->index('identifier');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dead_weight_details');
        Schema::dropIfExists('dead_weight_standards');
    }
};
