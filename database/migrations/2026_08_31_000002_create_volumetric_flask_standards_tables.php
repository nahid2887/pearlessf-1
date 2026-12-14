<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('volumetric_flask_standards', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Digital Weighing Balance');
            $table->string('sr_id_no');
            $table->date('valid_upto')->nullable();
            $table->string('traceability')->nullable();
            $table->string('range')->nullable();
            $table->string('resolution')->nullable();
            $table->string('linearity')->nullable();
            $table->string('uncertainty')->nullable();
            $table->text('remarks')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('volumetric_flask_test_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('standard_certificate_id')->constrained('standard_certificates')->onDelete('cascade');
            $table->integer('point_number')->default(1);
            $table->string('reading_label')->nullable();
            $table->decimal('nominal_value', 12, 4);
            $table->decimal('m1', 12, 4)->default(0);
            $table->decimal('m2', 12, 4)->default(0);
            $table->decimal('m3', 12, 4)->default(0);
            $table->decimal('avg_mass', 12, 4)->default(0);
            $table->decimal('measured_volume', 12, 4)->default(0);
            $table->decimal('error', 12, 4)->default(0);
            $table->decimal('uncertainty', 12, 4)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('volumetric_flask_test_data');
        Schema::dropIfExists('volumetric_flask_standards');
    }
};
