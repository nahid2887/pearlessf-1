<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('angle_standards', function (Blueprint $table) {
            $table->id();
            $table->string('ref_no')->nullable();
            $table->string('use_range');
            $table->string('name');
            $table->string('sr_id_no')->unique();
            $table->string('serial_no')->nullable();
            $table->string('certificate_no')->nullable();
            $table->date('cal_date')->nullable();
            $table->date('valid_upto');
            $table->string('unc')->nullable();
            $table->string('acc')->nullable();
            $table->string('traceability')->default('Transcal Technologies LLP');
            $table->string('material')->nullable()->default('Steel');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('angle_standard_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('angle_standard_id')->constrained('angle_standards')->onDelete('cascade');
            $table->string('identifier');
            $table->decimal('nominal_angle', 20, 6)->nullable();
            $table->string('angle_unit')->default('°');
            $table->decimal('std_value_current', 20, 10)->nullable();
            $table->decimal('std_unc_current', 20, 10)->nullable();
            $table->decimal('std_value_previous', 20, 10)->nullable();
            $table->decimal('drift', 20, 10)->nullable();
            $table->string('material_grade')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index('angle_standard_id');
            $table->index('identifier');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('angle_standard_details');
        Schema::dropIfExists('angle_standards');
    }
};
