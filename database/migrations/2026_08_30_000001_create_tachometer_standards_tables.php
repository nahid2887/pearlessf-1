<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================
        // TACHOMETER STANDARDS & TEST DATA
        // ============================================
        if (!Schema::hasTable('tachometer_standards')) {
            Schema::create('tachometer_standards', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->unsignedBigInteger('company_id')->nullable()->index();
                $table->string('name')->default('Digital Tachometer');
                $table->string('equipment_name')->nullable()->default('Digital Tachometer');
                $table->string('type')->nullable()->default('Tachometer / Speed Standard');
                $table->string('sr_id_no')->nullable()->default('21118263 / PCSL_ET_35');
                $table->string('model_no')->nullable()->default('DT-8850');
                $table->string('serial_no')->nullable();
                $table->string('manufacturer')->nullable()->default('CEM');
                $table->date('calibration_date')->nullable();
                $table->date('valid_upto')->nullable();
                $table->decimal('range_min', 15, 4)->default(5.0);
                $table->decimal('range_max', 15, 4)->default(99999.0);
                $table->string('unit')->default('rpm');
                $table->string('resolution')->default('0.1 rpm upto 999.9 rpm then 1 rpm');
                $table->decimal('accuracy', 10, 4)->default(0.05);
                $table->decimal('expanded_uncertainty', 15, 6)->default(0.52); // rpm
                $table->string('traceability')->nullable()->default('Transcal Technologies LLP');
                $table->string('work_order_no')->nullable();
                $table->string('calibrated_by')->nullable()->default('Md. Tufajjal Miah');
                $table->string('checked_by')->nullable()->default('Afzal Hussain');
                $table->string('environment')->nullable()->default('Temp: 20.3 °C, RH: 55% RH');
                $table->string('cal_procedure')->nullable()->default('SP-01');
                $table->string('ref_standard')->nullable()->default('IS:12508 :1988');
                $table->boolean('is_active')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('tachometer_test_data')) {
            Schema::create('tachometer_test_data', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tachometer_standard_id')->nullable()->constrained('tachometer_standards')->onDelete('cascade');
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->integer('point_number')->default(1);
                $table->decimal('nominal_setting', 15, 4)->default(10.0); // e.g. 10, 100, 500, 1000, 5000, 10000 rpm
                $table->string('mode')->nullable()->default('Non Contact'); // Non Contact / Contact
                $table->decimal('standard_reading', 15, 4)->default(10.0);
                $table->decimal('uuc_r1', 15, 4)->default(0.0);
                $table->decimal('uuc_r2', 15, 4)->default(0.0);
                $table->decimal('uuc_r3', 15, 4)->default(0.0);
                $table->decimal('uuc_avg', 15, 4)->default(0.0);
                $table->decimal('error', 15, 4)->default(0.0);
                $table->decimal('uncertainty', 15, 4)->default(0.0); // in rpm
                $table->string('remarks')->nullable()->default('Pass');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tachometer_test_data');
        Schema::dropIfExists('tachometer_standards');
    }
};
