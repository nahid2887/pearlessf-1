<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================
        // LUX STANDARDS & TEST DATA
        // ============================================
        if (!Schema::hasTable('lux_standards')) {
            Schema::create('lux_standards', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->unsignedBigInteger('company_id')->nullable()->index();
                $table->string('name')->default('Digital Lux Meter');
                $table->string('equipment_name')->nullable()->default('Digital Lux Meter');
                $table->string('type')->nullable()->default('Standard Lux Meter');
                $table->string('sr_id_no')->nullable(); // e.g. "7190417/PCSL_ENV_15"
                $table->string('model_no')->nullable();
                $table->string('serial_no')->nullable();
                $table->string('manufacturer')->nullable();
                $table->date('calibration_date')->nullable();
                $table->date('valid_upto')->nullable();
                $table->decimal('range_min', 15, 4)->default(0.0);
                $table->decimal('range_max', 15, 4)->default(200000.0);
                $table->string('unit')->default('lux');
                $table->string('resolution')->default('0.01/0.1/1/10/100 lux');
                $table->decimal('accuracy', 10, 4)->nullable();
                $table->decimal('expanded_uncertainty', 15, 6)->default(6.0); // %
                $table->string('traceability')->nullable(); // e.g. "G & B, Mumbai / NABL"
                $table->string('work_order_no')->nullable();
                $table->string('calibrated_by')->nullable();
                $table->string('checked_by')->nullable();
                $table->string('environment')->nullable();
                $table->string('cal_procedure')->nullable()->default('LX-01');
                $table->string('ref_standard')->nullable()->default('IS / ISO / In-House');
                $table->boolean('is_active')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('lux_test_data')) {
            Schema::create('lux_test_data', function (Blueprint $table) {
                $table->id();
                $table->foreignId('lux_standard_id')->nullable()->constrained('lux_standards')->onDelete('cascade');
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->integer('point_number')->default(1);
                $table->string('range_label')->nullable(); // e.g. "0 to 20 lux (0.01 lux)"
                $table->decimal('uuc_r1', 15, 4)->default(0.0);
                $table->decimal('uuc_r2', 15, 4)->default(0.0);
                $table->decimal('uuc_r3', 15, 4)->default(0.0);
                $table->decimal('uuc_avg', 15, 4)->default(0.0);
                $table->decimal('std_r1', 15, 4)->default(0.0);
                $table->decimal('std_r2', 15, 4)->default(0.0);
                $table->decimal('std_r3', 15, 4)->default(0.0);
                $table->decimal('std_avg', 15, 4)->default(0.0);
                $table->decimal('error', 15, 4)->default(0.0);
                $table->decimal('uncertainty', 15, 4)->default(0.0); // in % or lux
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lux_test_data');
        Schema::dropIfExists('lux_standards');
    }
};
