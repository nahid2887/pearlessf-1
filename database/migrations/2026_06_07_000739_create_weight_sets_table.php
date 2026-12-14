<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weight_sets', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('description', 500)->nullable();
            $table->string('class', 50)->nullable();
            $table->string('certification_number', 100)->nullable();
            $table->date('certification_date')->nullable();
            $table->date('valid_upto')->nullable();
            $table->string('traceability', 500)->nullable();
            $table->string('sr_id_no', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weight_sets');
    }
};
