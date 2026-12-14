<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Create standard_certificates FIRST
        if (!Schema::hasTable('standard_certificates')) {
            Schema::create('standard_certificates', function (Blueprint $table) {
                $table->id();
                $table->string('certificate_number', 100)->unique();
                $table->date('certificate_date');
                $table->date('issue_date');
                $table->date('next_calibration_date');
                $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
                $table->string('customer_name', 255)->nullable();
                $table->text('company_address')->nullable();
                $table->string('receipt_no', 100)->nullable();
                $table->date('receipt_date')->nullable();
                $table->string('calibrated_at', 50)->nullable();
                $table->string('condition_on_receipt', 50)->nullable();
                $table->string('location', 255)->nullable();
                $table->string('equipment_description', 255)->nullable();
                $table->decimal('range_min', 20, 10)->nullable();
                $table->decimal('range_max', 20, 10)->nullable();
                $table->decimal('least_count', 20, 10)->nullable();
                $table->string('least_count_unit', 10)->default('g');
                $table->string('make', 100)->nullable();
                $table->string('model_no', 100)->nullable();
                $table->string('serial_no', 100)->nullable();
                $table->string('identification_no', 100)->nullable();
                $table->string('equipment_class', 50)->nullable();
                $table->unsignedBigInteger('weight_set_id')->nullable();
                $table->string('sr_id_no', 100)->nullable();
                $table->string('traceability', 500)->nullable();
                $table->date('standard_valid_upto')->nullable();
                $table->string('work_instruction_no', 100)->nullable();
                $table->string('ref_standard_no', 100)->nullable();
                $table->decimal('ambient_temperature', 8, 2)->nullable();
                $table->decimal('ambient_humidity', 8, 2)->nullable();
                $table->decimal('repeatability_50_mean', 20, 10)->nullable();
                $table->decimal('repeatability_50_std_dev', 20, 10)->nullable();
                $table->decimal('repeatability_100_mean', 20, 10)->nullable();
                $table->decimal('repeatability_100_std_dev', 20, 10)->nullable();
                $table->string('authorized_signatory', 100)->nullable();
                $table->string('authorized_designation', 100)->nullable();
                $table->string('calibrated_by', 100)->nullable();
                $table->string('calibrated_designation', 100)->nullable();
                $table->string('laboratory_incharge', 100)->nullable();
                $table->text('remarks')->nullable();
                $table->enum('status', ['draft', 'issued', 'cancelled', 'expired'])->default('draft');
                $table->timestamps();
                $table->softDeletes();
            });
        }

        // Step 2: Create repeatability_test_data
        if (!Schema::hasTable('repeatability_test_data')) {
            Schema::create('repeatability_test_data', function (Blueprint $table) {
                $table->id();
                $table->foreignId('certificate_id')->constrained('standard_certificates')->onDelete('cascade');
                $table->integer('reading_number');
                $table->decimal('fifty_percent_reading', 20, 10)->nullable();
                $table->decimal('hundred_percent_reading', 20, 10);
                $table->decimal('mean_value', 20, 10)->nullable();
                $table->decimal('standard_deviation', 20, 10)->nullable();
                $table->decimal('type_a_uncertainty', 20, 10)->nullable();
                $table->timestamps();
            });
        }

        // Step 3: Create eccentricity_test_data
        if (!Schema::hasTable('eccentricity_test_data')) {
            Schema::create('eccentricity_test_data', function (Blueprint $table) {
                $table->id();
                $table->foreignId('certificate_id')->constrained('standard_certificates')->onDelete('cascade');
                $table->string('position', 50);
                $table->decimal('test_reading', 20, 10);
                $table->decimal('deviation_from_centre', 20, 10)->nullable();
                $table->decimal('d1', 20, 10)->nullable();
                $table->decimal('d2', 20, 10)->nullable();
                $table->timestamps();
            });
        }

        // Step 4: Create linearity_test_data
        if (!Schema::hasTable('linearity_test_data')) {
            Schema::create('linearity_test_data', function (Blueprint $table) {
                $table->id();
                $table->foreignId('certificate_id')->constrained('standard_certificates')->onDelete('cascade');
                $table->integer('serial_no');
                $table->decimal('applied_mass', 20, 10);
                $table->decimal('test_reading', 20, 10);
                $table->decimal('error', 20, 10);
                $table->decimal('uncertainty', 20, 10)->nullable();
                $table->timestamps();
            });
        }

        // Step 5: Create uncertainty_budgets
        if (!Schema::hasTable('uncertainty_budgets')) {
            Schema::create('uncertainty_budgets', function (Blueprint $table) {
                $table->id();
                $table->foreignId('certificate_id')->constrained('standard_certificates')->onDelete('cascade');
                $table->decimal('type_a_uncertainty', 20, 10)->nullable();
                $table->integer('degrees_freedom_a')->nullable();
                $table->decimal('mean_value', 20, 10)->nullable();
                $table->decimal('standard_deviation', 20, 10)->nullable();
                $table->decimal('u1_standard_uncertainty', 20, 10)->nullable();
                $table->decimal('u1_value', 20, 10)->nullable();
                $table->decimal('u2_drift_uncertainty', 20, 10)->nullable();
                $table->decimal('u2_value', 20, 10)->nullable();
                $table->decimal('u3_temperature_uncertainty', 20, 10)->nullable();
                $table->decimal('u3_value', 20, 10)->nullable();
                $table->decimal('u4_resolution_uncertainty', 20, 10)->nullable();
                $table->decimal('u4_value', 20, 10)->nullable();
                $table->decimal('u5_eccentricity_uncertainty', 20, 10)->nullable();
                $table->decimal('max_eccentricity_deviation', 20, 10)->nullable();
                $table->decimal('combined_uncertainty', 20, 10);
                $table->decimal('coverage_factor', 8, 2)->default(2);
                $table->decimal('expanded_uncertainty', 20, 10);
                $table->decimal('effective_degrees_freedom', 10, 2)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('uncertainty_budgets');
        Schema::dropIfExists('linearity_test_data');
        Schema::dropIfExists('eccentricity_test_data');
        Schema::dropIfExists('repeatability_test_data');
        Schema::dropIfExists('standard_certificates');
    }
};
