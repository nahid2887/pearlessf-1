<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('time_standards')) {
            Schema::create('time_standards', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->unsignedBigInteger('company_id')->nullable()->index();
                $table->string('name')->default('Digital Stopwatch / Timer');
                $table->string('equipment_name')->nullable()->default('Timer');
                $table->string('type')->nullable();
                $table->string('sr_id_no')->nullable();
                $table->string('model_no')->nullable();
                $table->string('serial_no')->nullable();
                $table->string('manufacturer')->nullable();
                $table->date('calibration_date')->nullable();
                $table->date('valid_upto')->nullable();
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

        if (!Schema::hasTable('time_test_data')) {
            Schema::create('time_test_data', function (Blueprint $table) {
                $table->id();
                $table->foreignId('time_standard_id')->nullable()->constrained('time_standards')->onDelete('cascade');
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->integer('point_number')->default(1);
                $table->string('point_label')->nullable(); // e.g. "Calibration Point 1"
                
                // Specified & Observed raw inputs
                $table->string('specified_time_str')->nullable(); // e.g. "00:30"
                $table->decimal('specified_time_seconds', 15, 4)->nullable(); // 1800.00
                $table->string('observed_time_str')->nullable(); // e.g. "00:30:00.475"
                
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

                // Uncertainty Budget & Calculation fields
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
                $table->decimal('human_reaction_unc', 15, 6)->nullable(); // L42
                $table->decimal('std_accuracy_unc', 15, 6)->nullable(); // M42
                $table->decimal('combined_uncertainty', 15, 6)->nullable(); // N42
                $table->decimal('veff', 20, 6)->nullable(); // O42
                $table->decimal('coverage_factor_k', 8, 4)->nullable(); // P42
                $table->decimal('expanded_uncertainty', 15, 6)->nullable(); // Q42 (± sec)
                $table->decimal('error_of_uuc', 15, 6)->nullable(); // R42

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('time_test_data');
        Schema::dropIfExists('time_standards');
    }
};
