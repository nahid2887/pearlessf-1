<?php
// database/seeders/CertificateSystemSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CertificateSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ===========================================
        // 1. Create Admin User
        // ===========================================
        $adminId = DB::table('users')->insertGetId([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@pearless.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'phone' => '+880123456789',
            'address' => 'Dhaka, Bangladesh',
            'role' => 'admin',
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ===========================================
        // 2. Create Sample Company
        // ===========================================
        $companyId = DB::table('companies')->insertGetId([
            'name' => 'ABC Pharmaceuticals Ltd.',
            'house' => 'House #45, Road #12',
            'city' => 'Dhaka',
            'zip_code' => '1212',
            'contact_primary' => '+8801712345678',
            'contact_alternative' => '+8801812345678',
            'email_primary' => 'info@abcpharma.com',
            'email_alternative' => 'support@abcpharma.com',
            'logo' => null,
            'payment_status' => 'paid',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ===========================================
        // 3. Create Standards
        // ===========================================
        $standardIds = [];
        $standards = [
            ['name' => 'Weighing Balance', 'slug' => 'weighing-balance', 'icon' => 'fas fa-weight-hanging', 'sort_order' => 1],
            ['name' => 'Temperature', 'slug' => 'temperature', 'icon' => 'fas fa-thermometer-half', 'sort_order' => 2],
            ['name' => 'Pressure', 'slug' => 'pressure', 'icon' => 'fas fa-tachometer-alt', 'sort_order' => 3],
            ['name' => 'Mass', 'slug' => 'mass', 'icon' => 'fas fa-balance-scale', 'sort_order' => 4],
            ['name' => 'Volume', 'slug' => 'volume', 'icon' => 'fas fa-flask', 'sort_order' => 5],
        ];

        foreach ($standards as $standard) {
            $standardIds[] = DB::table('standards')->insertGetId([
                'name' => $standard['name'],
                'slug' => $standard['slug'],
                'description' => "Calibration standard for {$standard['name']}",
                'icon' => $standard['icon'],
                'is_active' => true,
                'sort_order' => $standard['sort_order'],
                'created_by' => $adminId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ===========================================
        // 4. Create Weight Set
        // ===========================================
        $weightSetId = DB::table('weight_sets')->insertGetId([
            'name' => 'Class F1 Standard Weights Set',
            'description' => 'Complete set of F1 class standard weights for balance calibration',
            'class' => 'F1',
            'certification_number' => 'CERT-F1-2024-001',
            'certification_date' => '2024-01-15',
            'valid_upto' => '2025-01-14',
            'traceability' => 'Traceable to NIST standards via accredited laboratory',
            'sr_id_no' => 'SR-F1-001',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ===========================================
        // 5. Create Balance Standards (Weight Set Items)
        // ===========================================
        $balanceStandards = [
            [
                'use_range' => '1mg - 100mg',
                'name' => 'Micro Weight Set',
                'sr_id_no' => 'SR-MICRO-001',
                'valid_upto' => '2025-06-30',
                'traceability' => 'Traceable to NIST',
                'description' => 'Microgram range standard weights',
                'weight_set_id' => $weightSetId,
                'nominal_value' => 0.001,
                'uncertainty' => 0.000001,
                'certification_date' => '2024-06-01',
            ],
            [
                'use_range' => '100mg - 10g',
                'name' => 'Milligram Weight Set',
                'sr_id_no' => 'SR-MG-002',
                'valid_upto' => '2025-06-30',
                'traceability' => 'Traceable to NIST',
                'description' => 'Milligram range standard weights',
                'weight_set_id' => $weightSetId,
                'nominal_value' => 1.0,
                'uncertainty' => 0.00001,
                'certification_date' => '2024-06-01',
            ],
            [
                'use_range' => '10g - 500g',
                'name' => 'Gram Weight Set',
                'sr_id_no' => 'SR-GRAM-003',
                'valid_upto' => '2025-06-30',
                'traceability' => 'Traceable to NIST',
                'description' => 'Gram range standard weights',
                'weight_set_id' => $weightSetId,
                'nominal_value' => 100.0,
                'uncertainty' => 0.0001,
                'certification_date' => '2024-06-01',
            ],
            [
                'use_range' => '500g - 10kg',
                'name' => 'Kilogram Weight Set',
                'sr_id_no' => 'SR-KG-004',
                'valid_upto' => '2025-06-30',
                'traceability' => 'Traceable to NIST',
                'description' => 'Kilogram range standard weights',
                'weight_set_id' => $weightSetId,
                'nominal_value' => 1000.0,
                'uncertainty' => 0.001,
                'certification_date' => '2024-06-01',
            ],
        ];

        $balanceStandardIds = [];
        foreach ($balanceStandards as $bs) {
            $balanceStandardIds[] = DB::table('balance_standards')->insertGetId([
                'use_range' => $bs['use_range'],
                'name' => $bs['name'],
                'sr_id_no' => $bs['sr_id_no'],
                'valid_upto' => $bs['valid_upto'],
                'traceability' => $bs['traceability'],
                'description' => $bs['description'],
                'is_active' => true,
                'created_by' => $adminId,
                'weight_set_id' => $weightSetId,
                'nominal_value' => $bs['nominal_value'],
                'uncertainty' => $bs['uncertainty'],
                'certification_date' => $bs['certification_date'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ===========================================
        // 6. Create Standard Weight Details
        // ===========================================
        $weightDetails = [
            // For Micro Weight Set (balance_standard_id = first one)
            ['identifier' => 'W-001', 'weight' => 0.001, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 0.001000, 'std_unc_current' => 0.000001],
            ['identifier' => 'W-002', 'weight' => 0.002, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 0.002000, 'std_unc_current' => 0.000001],
            ['identifier' => 'W-005', 'weight' => 0.005, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 0.005000, 'std_unc_current' => 0.000001],
            ['identifier' => 'W-010', 'weight' => 0.01, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 0.010000, 'std_unc_current' => 0.000001],
            ['identifier' => 'W-020', 'weight' => 0.02, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 0.020000, 'std_unc_current' => 0.000001],
            ['identifier' => 'W-050', 'weight' => 0.05, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 0.050000, 'std_unc_current' => 0.000001],
            ['identifier' => 'W-100', 'weight' => 0.1, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 0.100000, 'std_unc_current' => 0.000001],

            // For Milligram Weight Set
            ['identifier' => 'W-500', 'weight' => 0.5, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 0.500000, 'std_unc_current' => 0.00001],
            ['identifier' => 'W-1G', 'weight' => 1, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 1.000000, 'std_unc_current' => 0.00001],
            ['identifier' => 'W-2G', 'weight' => 2, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 2.000000, 'std_unc_current' => 0.00001],
            ['identifier' => 'W-5G', 'weight' => 5, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 5.000000, 'std_unc_current' => 0.00001],
            ['identifier' => 'W-10G', 'weight' => 10, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 10.000000, 'std_unc_current' => 0.00001],
            ['identifier' => 'W-20G', 'weight' => 20, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 20.000000, 'std_unc_current' => 0.00001],
            ['identifier' => 'W-50G', 'weight' => 50, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 50.000000, 'std_unc_current' => 0.00001],
            ['identifier' => 'W-100G', 'weight' => 100, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 100.000000, 'std_unc_current' => 0.0001],
            ['identifier' => 'W-200G', 'weight' => 200, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 200.000000, 'std_unc_current' => 0.0001],
            ['identifier' => 'W-500G', 'weight' => 500, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 500.000000, 'std_unc_current' => 0.0005],

            // For Kilogram Weight Set
            ['identifier' => 'W-1KG', 'weight' => 1000, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 1000.000000, 'std_unc_current' => 0.001],
            ['identifier' => 'W-2KG', 'weight' => 2000, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 2000.000000, 'std_unc_current' => 0.002],
            ['identifier' => 'W-5KG', 'weight' => 5000, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 5000.000000, 'std_unc_current' => 0.005],
            ['identifier' => 'W-10KG', 'weight' => 10000, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 10000.000000, 'std_unc_current' => 0.01],
            ['identifier' => 'W-20KG', 'weight' => 20000, 'weight_unit' => 'g', 'class' => 'F1', 'std_value_current' => 20000.000000, 'std_unc_current' => 0.02],
        ];

        foreach ($weightDetails as $index => $detail) {
            // Assign to appropriate balance_standard_id based on weight range
            $balanceStandardId = $balanceStandardIds[0]; // Default to micro

            if ($detail['weight'] >= 1000) {
                $balanceStandardId = $balanceStandardIds[3]; // Kilogram set
            } elseif ($detail['weight'] >= 100) {
                $balanceStandardId = $balanceStandardIds[2]; // Gram set
            } elseif ($detail['weight'] >= 1) {
                $balanceStandardId = $balanceStandardIds[1]; // Milligram set
            } else {
                $balanceStandardId = $balanceStandardIds[0]; // Micro set
            }

            DB::table('standard_weight_details')->insert([
                'balance_standard_id' => $balanceStandardId,
                'identifier' => $detail['identifier'],
                'weight' => $detail['weight'],
                'weight_unit' => $detail['weight_unit'],
                'std_value_current' => $detail['std_value_current'],
                'std_unc_current' => $detail['std_unc_current'],
                'std_value_previous' => $detail['std_value_current'] - 0.000001,
                'drift' => 0.000001,
                'class' => $detail['class'],
                'sort_order' => $index,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ===========================================
        // 7. Create Sample Task
        // ===========================================
        DB::table('tasks')->insert([
            'task_name' => 'Weighing Balance Calibration - ABC Pharma',
            'order_number' => 'ORD-2024-001',
            'order_name' => 'Annual Calibration Service',
            'company_id' => $companyId,
            'assigned_to' => $adminId,
            'assigned_by' => $adminId,
            'payment_status' => 'paid',
            'total_payment' => 15000.00,
            'initial_payment' => 15000.00,
            'current_status' => 'completed',
            'due_date' => '2024-12-31',
            'completed_at' => now(),
            'description' => 'Annual calibration of weighing balances at ABC Pharmaceuticals',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ===========================================
        // 8. Create Sample Order
        // ===========================================
        DB::table('orders')->insert([
            'company_id' => $companyId,
            'order_number' => 'ORD-2024-001',
            'total_order' => 1,
            'completed_order' => 1,
            'ongoing_order' => 0,
            'payment_status' => 'paid',
            'work_status' => 'completed',
            'calibrated_at' => '2024-06-15',
            'last_calibration_date' => '2024-06-15',
            'next_calibration_date' => '2025-06-14',
            'order_date' => '2024-06-01',
            'due_date' => '2024-12-31',
            'completed_at' => now(),
            'total_amount' => 15000.00,
            'paid_amount' => 15000.00,
            'description' => 'Annual calibration service agreement',
            'certificate_number' => 'PCSL-240615-001-ABC',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ===========================================
        // 9. Create Sample Certificate
        // ===========================================
        $certificateId = DB::table('standard_certificates')->insertGetId([
            'certificate_number' => 'PCSL-240615-001-ABC',
            'certificate_date' => '2024-06-15',
            'issue_date' => '2024-06-15',
            'next_calibration_date' => '2025-06-14',
            'company_id' => $companyId,
            'customer_name' => 'Mr. John Doe',
            'company_address' => 'House #45, Road #12, Dhaka',
            'receipt_no' => 'REC-240615-001-ABC',
            'receipt_date' => '2024-06-01',
            'calibrated_at' => 'onsite',
            'condition_on_receipt' => 'Good',
            'location' => 'Dhaka, Bangladesh',
            'equipment_description' => 'Digital Weighing Balance',
            'range_min' => 0.001,
            'range_max' => 20000.000,
            'least_count' => 0.01,
            'least_count_unit' => 'g',
            'make' => 'Mettler Toledo',
            'model_no' => 'XS32001',
            'serial_no' => '366-87',
            'identification_no' => 'EQP-001',
            'equipment_class' => 'Class I',
            'weight_set_id' => $weightSetId,
            'sr_id_no' => 'SR-F1-001',
            'traceability' => 'Traceable to NIST standards',
            'standard_valid_upto' => '2025-06-30',
            'work_instruction_no' => 'WI/CAL/001',
            'ref_standard_no' => 'OIML R-76 - 1 & 2',
            'ambient_temperature' => 23.5,
            'ambient_humidity' => 48.0,
            'authorized_signatory' => 'Afzal Hussain',
            'authorized_designation' => 'Quality Manager',
            'calibrated_by' => 'Md. Tufajjal Miah',
            'calibrated_designation' => 'Sr. Calibration Engineer',
            'laboratory_incharge' => 'Dr. Md. Rahman',
            'remarks' => 'Certificate issued based on calibration performed at customer site',
            'status' => 'issued',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ===========================================
        // 10. Create Sample Certificate Test Data
        // ===========================================

        // Repeatability test data
        $repeatabilityReadings = [
            100.01, 100.00, 100.01, 100.01, 100.00,
            100.01, 100.00, 100.01, 100.00, 100.01
        ];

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

        // Eccentricity test data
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

        // Linearity test data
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

        // Uncertainty budget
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

        $this->command->info('✅ Certificate System Seeder completed successfully!');
        $this->command->info('📊 Admin Login: admin@pearless.com / password123');
        $this->command->info('📋 Sample Certificate: PCSL-240615-001-ABC');
    }
}
