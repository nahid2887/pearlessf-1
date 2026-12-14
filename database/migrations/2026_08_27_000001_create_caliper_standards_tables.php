<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================
        // CALIPER STANDARDS & TEST DATA
        // ============================================
        if (!Schema::hasTable('caliper_standards')) {
            Schema::create('caliper_standards', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->unsignedBigInteger('company_id')->nullable()->index();
                $table->string('name')->default('Slip gauge Set');
                $table->string('equipment_name')->nullable()->default('Slip Gauge Set / Caliper Master');
                $table->string('type')->nullable()->default('Slip Gauge / Optical Parallel');
                $table->string('sr_id_no')->nullable(); // e.g. "4317 / PCSL_DM_17"
                $table->string('model_no')->nullable();
                $table->string('serial_no')->nullable();
                $table->string('manufacturer')->nullable();
                $table->date('calibration_date')->nullable();
                $table->date('valid_upto')->nullable();
                $table->decimal('range_min', 15, 4)->default(0.0);
                $table->decimal('range_max', 15, 4)->default(100.0);
                $table->string('unit')->default('mm');
                $table->decimal('resolution', 10, 4)->default(0.01);
                $table->decimal('accuracy', 10, 4)->default(0.09); // µm accuracy
                $table->decimal('expanded_uncertainty', 15, 6)->nullable(); // µm
                $table->string('traceability')->nullable(); // e.g. "TransCal Technologies LLP,Bengaluru"
                $table->string('work_order_no')->nullable();
                $table->string('calibrated_by')->nullable();
                $table->string('checked_by')->nullable();
                $table->string('environment')->nullable();
                $table->string('cal_procedure')->nullable()->default('WI-DM-01');
                $table->string('ref_standard')->nullable()->default('IS:3651-P1 & P2');
                $table->boolean('is_active')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('caliper_test_data')) {
            Schema::create('caliper_test_data', function (Blueprint $table) {
                $table->id();
                $table->foreignId('caliper_standard_id')->nullable()->constrained('caliper_standards')->onDelete('cascade');
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->integer('point_number')->default(1);
                $table->decimal('nominal_size', 15, 4)->default(0.0); // mm
                $table->decimal('deviation_um', 15, 4)->default(0.0); // µm
                $table->decimal('deviation_mm', 15, 6)->default(0.0); // mm = µm / 1000
                $table->decimal('standard_value', 15, 6)->default(0.0); // mm = nominal + deviation_mm
                $table->string('slip_size_label')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('caliper_test_data');
        Schema::dropIfExists('caliper_standards');
    }
};
