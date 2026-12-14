<?php
// database/seeders/CertificateSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CertificateSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks
        Schema::disableForeignKeyConstraints();
        DB::table('standard_certificates')->truncate();
        DB::table('repeatability_test_data')->truncate();
        DB::table('eccentricity_test_data')->truncate();
        DB::table('linearity_test_data')->truncate();
        DB::table('uncertainty_budgets')->truncate();
        Schema::enableForeignKeyConstraints();

        // Get required IDs
        $companyId = DB::table('companies')->value('id');
        $weightSetId = DB::table('weight_sets')->value('id');

        if (!$companyId) {
            $this->command->error('No company found! Please run CompanySeeder first.');
            return;
        }

        // Sample certificates data
        $certificates = [
            [
                'certificate_number' => 'PCSL-240615-001-ABC',
                'certificate_date' => '2024-06-15',
                'issue_date' => '2024-06-15',
                'next_calibration_date' => '2025-06-14',
                'customer_name' => 'Mr. John Doe',
                'company_address' => 'House #45, Road #12, Dhaka-1212',
                'receipt_no' => 'REC-240615-001',
                'receipt_date' => '2024-06-01',
                'calibrated_at' => 'onsite',
                'condition_on_receipt' => 'Good',
                'location' => 'Dhaka, Bangladesh',
                'equipment_description' => 'Digital Analytical Balance',
                'range_min' => 0.001,
                'range_max' => 220.000,
                'least_count' => 0.001,
                'least_count_unit' => 'g',
                'make' => 'Mettler Toledo',
                'model_no' => 'XS32001',
                'serial_no' => '366-87',
                'identification_no' => 'EQP-BAL-001',
                'equipment_class' => 'Class I',
                'sr_id_no' => 'SR-F1-001',
                'traceability' => 'Traceable to NIST standards',
                'standard_valid_upto' => date('Y-m-d', strtotime('+1 year')),
                'work_instruction_no' => 'WI/CAL/001',
                'ref_standard_no' => 'OIML R-76 - 1 & 2',
                'ambient_temperature' => 23.5,
                'ambient_humidity' => 48.0,
                'repeatability_50_mean' => 50.01,
                'repeatability_50_std_dev' => 0.01,
                'repeatability_100_mean' => 100.01,
                'repeatability_100_std_dev' => 0.01,
                'authorized_signatory' => 'Afzal Hussain',
                'authorized_designation' => 'Quality Manager',
                'calibrated_by' => 'Md. Tufajjal Miah',
                'calibrated_designation' => 'Sr. Calibration Engineer',
                'laboratory_incharge' => 'Dr. Md. Rahman',
                'remarks' => 'Certificate issued based on calibration performed at customer site. All tests passed within specification.',
                'status' => 'issued',
            ],
            [
                'certificate_number' => 'PCSL-241015-002-XYZ',
                'certificate_date' => '2024-10-15',
                'issue_date' => '2024-10-15',
                'next_calibration_date' => '2025-10-14',
                'customer_name' => 'Ms. Sarah Ahmed',
                'company_address' => 'Plot #78, Industrial Area, Chattogram',
                'receipt_no' => 'REC-241015-002',
                'receipt_date' => '2024-10-01',
                'calibrated_at' => 'offsite',
                'condition_on_receipt' => 'Satisfactory',
                'location' => 'Chattogram, Bangladesh',
                'equipment_description' => 'Precision Top-loading Balance',
                'range_min' => 0.01,
                'range_max' => 5000.000,
                'least_count' => 0.01,
                'least_count_unit' => 'g',
                'make' => 'Sartorius',
                'model_no' => 'Cubis MSA',
                'serial_no' => 'SAT-8923',
                'identification_no' => 'EQP-BAL-045',
                'equipment_class' => 'Class II',
                'sr_id_no' => 'SR-F1-001',
                'traceability' => 'Traceable to NIST standards',
                'standard_valid_upto' => date('Y-m-d', strtotime('+1 year')),
                'work_instruction_no' => 'WI/CAL/002',
                'ref_standard_no' => 'ISO 9001:2015',
                'ambient_temperature' => 24.0,
                'ambient_humidity' => 52.0,
                'repeatability_50_mean' => 2500.02,
                'repeatability_50_std_dev' => 0.02,
                'repeatability_100_mean' => 5000.00,
                'repeatability_100_std_dev' => 0.03,
                'authorized_signatory' => 'Afzal Hussain',
                'authorized_designation' => 'Quality Manager',
                'calibrated_by' => 'Md. Tufajjal Miah',
                'calibrated_designation' => 'Sr. Calibration Engineer',
                'laboratory_incharge' => 'Dr. Md. Rahman',
                'remarks' => 'Certificate issued after successful calibration. Instrument meets manufacturer specifications.',
                'status' => 'issued',
            ],
        ];

        foreach ($certificates as $cert) {
            $certificateId = DB::table('standard_certificates')->insertGetId(array_merge([
                'company_id' => $companyId,
                'weight_set_id' => $weightSetId,
                'created_at' => now(),
                'updated_at' => now(),
            ], $cert));

            // ===========================================
            // Repeatability Test Data
            // ===========================================
            $repeatabilityReadings = [100.01, 100.00, 100.01, 100.01, 100.00, 100.01, 100.00, 100.01, 100.00, 100.01];

            foreach ($repeatabilityReadings as $index => $reading) {
                DB::table('repeatability_test_data')->insert([
                    'certificate_id' => $certificateId,
                    'reading_number' => $index + 1,
                    'fifty_percent_reading' => 50.01,
                    'hundred_percent_reading' => $reading,
                    'mean_value' => 100.01,
                    'standard_deviation' => 0.0048,
                    'type_a_uncertainty' => 0.0015,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // ===========================================
            // Eccentricity Test Data
            // ===========================================
            $eccentricityPositions = [
                ['position' => 'Top Left', 'reading' => 200.00011],
                ['position' => 'Top Right', 'reading' => 200.00010],
                ['position' => 'Centre', 'reading' => 200.00011],
                ['position' => 'Bottom Left', 'reading' => 200.00009],
                ['position' => 'Bottom Right', 'reading' => 200.00008],
            ];

            foreach ($eccentricityPositions as $pos) {
                DB::table('eccentricity_test_data')->insert([
                    'certificate_id' => $certificateId,
                    'position' => $pos['position'],
                    'test_reading' => $pos['reading'],
                    'deviation_from_centre' => $pos['reading'] - 200.00011,
                    'd1' => 150,
                    'd2' => 300,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // ===========================================
            // Linearity Test Data
            // ===========================================
            $linearityPoints = [
                ['applied' => 0.200006, 'reading' => 0.200006],
                ['applied' => 1.000014, 'reading' => 1.000014],
                ['applied' => 2.000007, 'reading' => 2.000007],
                ['applied' => 5.000000, 'reading' => 5.000000],
                ['applied' => 10.000000, 'reading' => 10.000000],
                ['applied' => 20.000000, 'reading' => 20.000000],
                ['applied' => 50.000000, 'reading' => 50.000000],
                ['applied' => 100.000000, 'reading' => 100.000000],
                ['applied' => 200.000000, 'reading' => 200.000000],
            ];

            foreach ($linearityPoints as $index => $point) {
                DB::table('linearity_test_data')->insert([
                    'certificate_id' => $certificateId,
                    'serial_no' => $index + 1,
                    'applied_mass' => $point['applied'],
                    'test_reading' => $point['reading'],
                    'error' => $point['reading'] - $point['applied'],
                    'uncertainty' => 0.0055,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // ===========================================
            // Uncertainty Budget
            // ===========================================
            DB::table('uncertainty_budgets')->insert([
                'certificate_id' => $certificateId,
                'type_a_uncertainty' => 0.0015,
                'degrees_freedom_a' => 9,
                'mean_value' => 100.01,
                'standard_deviation' => 0.0048,
                'u1_standard_uncertainty' => 0.0000005,
                'u1_value' => 0.000001,
                'u2_drift_uncertainty' => 0.000000,
                'u2_value' => 0.000000,
                'u3_temperature_uncertainty' => 0.000138,
                'u3_value' => 0.000240,
                'u4_resolution_uncertainty' => 0.002887,
                'u4_value' => 0.01,
                'u5_eccentricity_uncertainty' => 0.000014,
                'max_eccentricity_deviation' => 0.00003,
                'combined_uncertainty' => 0.00325,
                'coverage_factor' => 2,
                'expanded_uncertainty' => 0.0065,
                'effective_degrees_freedom' => 49.95,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('✅ Certificates seeded successfully!');
        $this->command->info('📋 Total certificates created: ' . count($certificates));
    }
}
