<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================
        // SOUND STANDARDS & TEST DATA
        // ============================================
        if (!Schema::hasTable('sound_standards')) {
            Schema::create('sound_standards', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->unsignedBigInteger('company_id')->nullable()->index();
                $table->string('name')->default('Sound Level Calibrator');
                $table->string('equipment_name')->nullable()->default('Sound Level Calibrator');
                $table->string('type')->nullable()->default('Sound Calibrator');
                $table->string('sr_id_no')->nullable(); // e.g. "Q667864/PCSL_ENV_17"
                $table->string('model_no')->nullable()->default('SC-942');
                $table->string('serial_no')->nullable();
                $table->string('manufacturer')->nullable()->default('Lutron');
                $table->date('calibration_date')->nullable();
                $table->date('valid_upto')->nullable();
                $table->decimal('range_min', 15, 4)->default(94.0);
                $table->decimal('range_max', 15, 4)->default(114.0);
                $table->string('unit')->default('dB');
                $table->string('resolution')->default('0.1 dB');
                $table->decimal('accuracy', 10, 4)->default(0.0);
                $table->decimal('expanded_uncertainty', 15, 6)->default(0.26); // dB
                $table->string('traceability')->nullable()->default('Transcal Technologies LLP, Bengaluru');
                $table->string('work_order_no')->nullable();
                $table->string('calibrated_by')->nullable();
                $table->string('checked_by')->nullable();
                $table->string('environment')->nullable();
                $table->string('cal_procedure')->nullable()->default('WI-SD-01');
                $table->string('ref_standard')->nullable()->default('IS:9779:1981');
                $table->boolean('is_active')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('sound_test_data')) {
            Schema::create('sound_test_data', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sound_standard_id')->nullable()->constrained('sound_standards')->onDelete('cascade');
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->integer('point_number')->default(1);
                $table->decimal('nominal_setting', 15, 4)->default(94.0); // e.g. 94 or 114 dB
                $table->string('frequency')->nullable()->default('@ 1 kHz');
                $table->string('weighting')->nullable()->default("'A' Wtg.");
                $table->decimal('uuc_r1', 15, 4)->default(0.0);
                $table->decimal('uuc_r2', 15, 4)->default(0.0);
                $table->decimal('uuc_r3', 15, 4)->default(0.0);
                $table->decimal('uuc_avg', 15, 4)->default(0.0);
                $table->decimal('error', 15, 4)->default(0.0);
                $table->decimal('uncertainty', 15, 4)->default(0.0); // in dB
                $table->string('remarks')->nullable()->default('Pass');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sound_test_data');
        Schema::dropIfExists('sound_standards');
    }
};
