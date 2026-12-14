<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================
        // GLASSWARE (MEASURING CYLINDER) STANDARDS
        // ============================================
        if (!Schema::hasTable('glassware_standards')) {
            Schema::create('glassware_standards', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->unsignedBigInteger('company_id')->nullable()->index();
                $table->string('name')->default('Digital Weighing Balance');
                $table->string('equipment_name')->nullable()->default('Digital Weighing Balance');
                $table->string('type')->nullable()->default('Glassware Standard / Master Calibrator');
                $table->string('sr_id_no')->nullable()->default('D482641044 / PCSL_MS_02');
                $table->string('model_no')->nullable()->default('--');
                $table->string('serial_no')->nullable();
                $table->string('manufacturer')->nullable()->default('Mettler Toledo / Transcal');
                $table->date('calibration_date')->nullable();
                $table->date('valid_upto')->nullable();
                $table->decimal('range_min', 15, 4)->default(0.0);
                $table->decimal('range_max', 15, 4)->default(6200.0);
                $table->string('unit')->default('g');
                $table->string('resolution')->default('0.0001 g');
                $table->decimal('accuracy', 10, 4)->default(0.0001);
                $table->decimal('expanded_uncertainty', 15, 6)->default(0.0003); // g
                $table->string('traceability')->nullable()->default('TranscalTechnologies LLP,Bengaluru');
                $table->string('work_order_no')->nullable();
                $table->string('calibrated_by')->nullable()->default('Md. Tufajjal Miah');
                $table->string('checked_by')->nullable()->default('Afzal Hussain');
                $table->string('environment')->nullable()->default('Temp: 20.1 °C, RH: 55% RH');
                $table->string('cal_procedure')->nullable()->default('VM-02');
                $table->string('ref_standard')->nullable()->default('ISO 4787:2021');
                $table->boolean('is_active')->default(true);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('glassware_test_data')) {
            Schema::create('glassware_test_data', function (Blueprint $table) {
                $table->id();
                $table->foreignId('glassware_standard_id')->nullable()->constrained('glassware_standards')->onDelete('cascade');
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->integer('point_number')->default(1);
                $table->decimal('nominal_value', 15, 4)->default(10.0); // e.g. 10 ml, 50 ml, 100 ml
                $table->string('reading_label')->nullable()->default('10 % of Nominal Value');
                $table->decimal('m1', 15, 4)->default(0.0);
                $table->decimal('m2', 15, 4)->default(0.0);
                $table->decimal('m3', 15, 4)->default(0.0);
                $table->decimal('avg_mass', 15, 4)->default(0.0); // g
                $table->decimal('measured_volume', 15, 6)->default(0.0); // ml (V20 or V27)
                $table->decimal('error', 15, 6)->default(0.0); // ml
                $table->decimal('uncertainty', 15, 6)->default(0.005); // ± ml
                $table->string('remarks')->nullable()->default('Pass');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('glassware_test_data');
        Schema::dropIfExists('glassware_standards');
    }
};
