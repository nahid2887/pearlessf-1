<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================
        // 1. SPEED STANDARDS & TEST DATA
        // ============================================
        if (!Schema::hasTable('speed_standards')) {
            Schema::create('speed_standards', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->unsignedBigInteger('company_id')->nullable()->index();
                $table->string('name')->default('Digital Tachometer');
                $table->string('equipment_name')->nullable()->default('Speed');
                $table->string('type')->nullable();
                $table->string('sr_id_no')->nullable();
                $table->string('model_no')->nullable();
                $table->string('serial_no')->nullable();
                $table->string('manufacturer')->nullable();
                $table->date('calibration_date')->nullable();
                $table->date('valid_upto')->nullable();
                $table->decimal('max_capacity', 15, 2)->nullable()->default(99999.0);
                $table->decimal('resolution', 10, 4)->default(0.1);
                $table->decimal('accuracy', 10, 4)->default(0.1);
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

        if (!Schema::hasTable('speed_test_data')) {
            Schema::create('speed_test_data', function (Blueprint $table) {
                $table->id();
                $table->foreignId('speed_standard_id')->nullable()->constrained('speed_standards')->onDelete('cascade');
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->integer('point_number')->default(1);
                $table->string('point_label')->nullable(); // e.g. "Calibration Point 1"
                
                $table->decimal('observed_r1', 15, 4)->nullable();
                $table->decimal('observed_r2', 15, 4)->nullable();
                $table->decimal('observed_r3', 15, 4)->nullable();
                $table->decimal('observed_r4', 15, 4)->nullable();
                $table->decimal('observed_r5', 15, 4)->nullable();

                $table->decimal('specified_r1', 15, 4)->nullable();
                $table->decimal('specified_r2', 15, 4)->nullable();
                $table->decimal('specified_r3', 15, 4)->nullable();
                $table->decimal('specified_r4', 15, 4)->nullable();
                $table->decimal('specified_r5', 15, 4)->nullable();

                $table->decimal('std_in_unc_percent', 10, 4)->default(0.38); // S40
                $table->decimal('observed_mean', 15, 6)->nullable(); // B40
                $table->decimal('uncertainty_delta', 15, 6)->nullable(); // C40
                $table->decimal('correction', 15, 6)->nullable(); // D40
                $table->decimal('true_value', 15, 6)->nullable(); // E40
                $table->decimal('specified_mean', 15, 6)->nullable(); // F40
                $table->decimal('type_a_std', 15, 6)->nullable(); // G40
                $table->decimal('type_a_uuc', 15, 6)->nullable(); // H40
                $table->decimal('std_certificate', 15, 6)->nullable(); // I40
                $table->decimal('std_drift', 15, 6)->nullable(); // J40
                $table->decimal('uuc_resolution_unc', 15, 6)->nullable(); // K40
                $table->decimal('std_accuracy_unc', 15, 6)->nullable(); // L40
                $table->decimal('combined_uncertainty', 15, 6)->nullable(); // M40
                $table->decimal('veff', 20, 6)->nullable(); // N40
                $table->decimal('coverage_factor_k', 8, 4)->nullable(); // O40
                $table->decimal('expanded_uncertainty', 15, 6)->nullable(); // P40 (± RPM)
                $table->decimal('error_of_uuc', 15, 6)->nullable(); // Q40

                $table->timestamps();
            });
        }

        // ============================================
        // 2. LENGTH / DIMENSION STANDARDS & TEST DATA
        // ============================================
        if (!Schema::hasTable('length_standards')) {
            Schema::create('length_standards', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->unsignedBigInteger('company_id')->nullable()->index();
                $table->string('name')->default('Digimatic Caliper / Vernier');
                $table->string('equipment_name')->nullable()->default('Dimension');
                $table->string('type')->nullable();
                $table->string('sr_id_no')->nullable();
                $table->string('model_no')->nullable();
                $table->string('serial_no')->nullable();
                $table->string('manufacturer')->nullable();
                $table->date('calibration_date')->nullable();
                $table->date('valid_upto')->nullable();
                $table->decimal('max_capacity', 15, 2)->nullable()->default(300.0);
                $table->decimal('resolution', 10, 4)->default(0.01);
                $table->decimal('accuracy', 10, 4)->default(0.01);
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

        if (!Schema::hasTable('length_test_data')) {
            Schema::create('length_test_data', function (Blueprint $table) {
                $table->id();
                $table->foreignId('length_standard_id')->nullable()->constrained('length_standards')->onDelete('cascade');
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->integer('point_number')->default(1);
                $table->string('point_label')->nullable(); // e.g. "Canister Diameter(ISO)"
                
                $table->decimal('observed_r1', 15, 4)->nullable();
                $table->decimal('observed_r2', 15, 4)->nullable();
                $table->decimal('observed_r3', 15, 4)->nullable();
                $table->decimal('observed_r4', 15, 4)->nullable();
                $table->decimal('observed_r5', 15, 4)->nullable();

                $table->decimal('specified_r1', 15, 4)->nullable();
                $table->decimal('specified_r2', 15, 4)->nullable();
                $table->decimal('specified_r3', 15, 4)->nullable();
                $table->decimal('specified_r4', 15, 4)->nullable();
                $table->decimal('specified_r5', 15, 4)->nullable();

                $table->decimal('observed_mean', 15, 6)->nullable(); // B42
                $table->decimal('uncertainty_delta', 15, 6)->nullable(); // C42
                $table->decimal('correction', 15, 6)->nullable(); // D42
                $table->decimal('true_value', 15, 6)->nullable(); // E42
                $table->decimal('specified_mean', 15, 6)->nullable(); // F42
                $table->decimal('type_a_std', 15, 6)->nullable(); // G42
                $table->decimal('type_a_uuc', 15, 6)->nullable(); // H42
                $table->decimal('std_certificate', 15, 6)->nullable(); // I42
                $table->decimal('std_drift', 15, 6)->nullable(); // J42
                $table->decimal('human_error', 15, 6)->nullable(); // K42
                $table->decimal('std_resolution', 15, 6)->nullable(); // L42
                $table->decimal('temp_drift', 15, 6)->nullable(); // M42
                $table->decimal('temp_variation', 15, 6)->nullable(); // N42
                $table->decimal('combined_uncertainty', 15, 6)->nullable(); // O42
                $table->decimal('veff', 20, 6)->nullable(); // P42
                $table->decimal('coverage_factor_k', 8, 4)->nullable(); // Q42
                $table->decimal('expanded_uncertainty', 15, 6)->nullable(); // R42 (± mm)
                $table->decimal('error_of_uuc', 15, 6)->nullable(); // S42

                $table->timestamps();
            });
        }

        // ============================================
        // 3. TEMPERATURE STANDARDS & TEST DATA
        // ============================================
        if (!Schema::hasTable('temperature_standards')) {
            Schema::create('temperature_standards', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->unsignedBigInteger('company_id')->nullable()->index();
                $table->string('name')->default('Data Logger with RTD Sensor');
                $table->string('equipment_name')->nullable()->default('Temperature');
                $table->string('type')->nullable();
                $table->string('sr_id_no')->nullable();
                $table->string('model_no')->nullable();
                $table->string('serial_no')->nullable();
                $table->string('manufacturer')->nullable();
                $table->date('calibration_date')->nullable();
                $table->date('valid_upto')->nullable();
                $table->decimal('max_capacity', 15, 2)->nullable()->default(300.0);
                $table->decimal('resolution', 10, 4)->default(0.1);
                $table->decimal('accuracy', 10, 4)->default(0.1);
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

        if (!Schema::hasTable('temperature_test_data')) {
            Schema::create('temperature_test_data', function (Blueprint $table) {
                $table->id();
                $table->foreignId('temperature_standard_id')->nullable()->constrained('temperature_standards')->onDelete('cascade');
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->integer('point_number')->default(1);
                $table->string('point_label')->nullable(); // e.g. "40°C"
                
                $table->decimal('observed_r1', 15, 4)->nullable();
                $table->decimal('observed_r2', 15, 4)->nullable();
                $table->decimal('observed_r3', 15, 4)->nullable();
                $table->decimal('observed_r4', 15, 4)->nullable();
                $table->decimal('observed_r5', 15, 4)->nullable();

                $table->decimal('specified_r1', 15, 4)->nullable();
                $table->decimal('specified_r2', 15, 4)->nullable();
                $table->decimal('specified_r3', 15, 4)->nullable();
                $table->decimal('specified_r4', 15, 4)->nullable();
                $table->decimal('specified_r5', 15, 4)->nullable();

                $table->decimal('observed_mean', 15, 6)->nullable(); // B42
                $table->decimal('uncertainty_delta', 15, 6)->nullable(); // C42
                $table->decimal('correction', 15, 6)->nullable(); // D42
                $table->decimal('true_value', 15, 6)->nullable(); // E42
                $table->decimal('specified_mean', 15, 6)->nullable(); // F42
                $table->decimal('type_a_std', 15, 6)->nullable(); // G42
                $table->decimal('type_a_uuc', 15, 6)->nullable(); // H42
                $table->decimal('std_certificate', 15, 6)->nullable(); // I42
                $table->decimal('std_drift', 15, 6)->nullable(); // J42
                $table->decimal('uuc_resolution_unc', 15, 6)->nullable(); // K42
                $table->decimal('std_resolution_unc', 15, 6)->nullable(); // L42
                $table->decimal('chamber_homogeneity', 15, 6)->nullable(); // M42
                $table->decimal('chamber_stability', 15, 6)->nullable(); // N42
                $table->decimal('combined_uncertainty', 15, 6)->nullable(); // O42
                $table->decimal('veff', 20, 6)->nullable(); // P42
                $table->decimal('coverage_factor_k', 8, 4)->nullable(); // Q42
                $table->decimal('expanded_uncertainty', 15, 6)->nullable(); // R42 (± °C)
                $table->decimal('error_of_uuc', 15, 6)->nullable(); // S42

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('temperature_test_data');
        Schema::dropIfExists('temperature_standards');
        Schema::dropIfExists('length_test_data');
        Schema::dropIfExists('length_standards');
        Schema::dropIfExists('speed_test_data');
        Schema::dropIfExists('speed_standards');
    }
};
