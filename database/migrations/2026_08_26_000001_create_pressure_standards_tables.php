<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================
        // PRESSURE STANDARDS & TEST DATA
        // ============================================
        if (!Schema::hasTable('pressure_standards')) {
            Schema::create('pressure_standards', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->unsignedBigInteger('company_id')->nullable()->index();
                $table->string('name')->default('Digital Pressure Gauge');
                $table->string('equipment_name')->nullable()->default('Pressure');
                $table->string('type')->nullable()->default('Digital / Pneumatic');
                $table->string('sr_id_no')->nullable();
                $table->string('model_no')->nullable();
                $table->string('serial_no')->nullable();
                $table->string('manufacturer')->nullable();
                $table->date('calibration_date')->nullable();
                $table->date('valid_upto')->nullable();
                $table->decimal('range_min', 15, 4)->default(0.0);
                $table->decimal('range_max', 15, 4)->default(10.0);
                $table->string('unit')->default('bar');
                $table->decimal('resolution', 10, 4)->default(0.001);
                $table->decimal('accuracy', 10, 4)->default(0.05);
                $table->string('traceability')->nullable();
                $table->string('work_order_no')->nullable();
                $table->string('calibrated_by')->nullable();
                $table->string('checked_by')->nullable();
                $table->string('environment')->nullable();
                $table->boolean('is_active')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('pressure_test_data')) {
            Schema::create('pressure_test_data', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pressure_standard_id')->nullable()->constrained('pressure_standards')->onDelete('cascade');
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->integer('point_number')->default(1);
                $table->string('point_label')->nullable(); // e.g. "2 bar"
                
                $table->decimal('uuc_reading', 15, 4)->nullable();
                $table->decimal('std_m1_up', 15, 4)->nullable();
                $table->decimal('std_m2_down', 15, 4)->nullable();

                $table->decimal('mean_value', 15, 6)->nullable();
                $table->decimal('error_value', 15, 6)->nullable();
                $table->decimal('hysteresis', 15, 6)->nullable();
                $table->decimal('std_expanded_unc', 15, 6)->default(0.0051);
                
                $table->decimal('u_standard', 15, 6)->nullable();
                $table->decimal('u_resolution', 15, 6)->nullable();
                $table->decimal('u_zero_dev', 15, 6)->nullable();
                $table->decimal('u_hysteresis', 15, 6)->nullable();
                $table->decimal('u_repeatability', 15, 6)->default(0.0);
                $table->decimal('combined_uncertainty', 15, 6)->nullable();
                $table->decimal('coverage_factor_k', 8, 4)->default(2.0);
                $table->decimal('expanded_uncertainty', 15, 6)->nullable(); // ± in selected unit

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pressure_test_data');
        Schema::dropIfExists('pressure_standards');
    }
};
