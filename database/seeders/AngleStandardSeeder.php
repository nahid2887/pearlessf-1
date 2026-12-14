<?php

namespace Database\Seeders;

use App\Models\AngleStandard;
use App\Models\AngleStandardDetail;
use App\Models\User;
use Illuminate\Database\Seeder;

class AngleStandardSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();
        $adminId = $admin ? $admin->id : 1;

        // 1. Digital Bevel Protractor (Ref 6)
        $std1 = AngleStandard::firstOrCreate(
            ['sr_id_no' => 'PCSL_DM_06'],
            [
                'ref_no' => '6',
                'use_range' => '0 - 360 ˚',
                'name' => 'Digital Bevel Protractor',
                'serial_no' => '171965',
                'certificate_no' => 'M-221130-2-3',
                'cal_date' => '2025-10-23',
                'valid_upto' => '2026-10-22',
                'unc' => '1.6',
                'acc' => '1',
                'traceability' => 'Transcal Technologies LLP',
                'material' => 'Steel',
                'description' => 'Digital bevel protractor calibration standard with 0 - 360 degree range.',
                'is_active' => true,
                'created_by' => $adminId,
            ]
        );

        $std1Details = [
            ['identifier' => 'PCSL_DM_06 Point 0°', 'nominal_angle' => 0.0, 'angle_unit' => '°', 'std_value_current' => 0.0000, 'std_unc_current' => 0.0016, 'std_value_previous' => 0.0000, 'drift' => 0.0000, 'material_grade' => 'Steel Grade 1', 'sort_order' => 1],
            ['identifier' => 'PCSL_DM_06 Point 45°', 'nominal_angle' => 45.0, 'angle_unit' => '°', 'std_value_current' => 45.0002, 'std_unc_current' => 0.0016, 'std_value_previous' => 45.0000, 'drift' => 0.0002, 'material_grade' => 'Steel Grade 1', 'sort_order' => 2],
            ['identifier' => 'PCSL_DM_06 Point 90°', 'nominal_angle' => 90.0, 'angle_unit' => '°', 'std_value_current' => 90.0005, 'std_unc_current' => 0.0016, 'std_value_previous' => 90.0002, 'drift' => 0.0003, 'material_grade' => 'Steel Grade 1', 'sort_order' => 3],
            ['identifier' => 'PCSL_DM_06 Point 180°', 'nominal_angle' => 180.0, 'angle_unit' => '°', 'std_value_current' => 180.0004, 'std_unc_current' => 0.0016, 'std_value_previous' => 180.0001, 'drift' => 0.0003, 'material_grade' => 'Steel Grade 1', 'sort_order' => 4],
            ['identifier' => 'PCSL_DM_06 Point 270°', 'nominal_angle' => 270.0, 'angle_unit' => '°', 'std_value_current' => 270.0006, 'std_unc_current' => 0.0016, 'std_value_previous' => 270.0003, 'drift' => 0.0003, 'material_grade' => 'Steel Grade 1', 'sort_order' => 5],
            ['identifier' => 'PCSL_DM_06 Point 360°', 'nominal_angle' => 360.0, 'angle_unit' => '°', 'std_value_current' => 360.0000, 'std_unc_current' => 0.0016, 'std_value_previous' => 360.0000, 'drift' => 0.0000, 'material_grade' => 'Steel Grade 1', 'sort_order' => 6],
        ];

        foreach ($std1Details as $d) {
            AngleStandardDetail::firstOrCreate(
                ['angle_standard_id' => $std1->id, 'identifier' => $d['identifier']],
                $d
            );
        }

        // 2. Angle Block Gauge (Ref 9)
        $std2 = AngleStandard::firstOrCreate(
            ['sr_id_no' => 'PCSL_DM_09'],
            [
                'ref_no' => '9',
                'use_range' => '3˚ ,5˚,90˚A-D',
                'name' => 'Angle Block Gauge',
                'serial_no' => 'AG 3665',
                'certificate_no' => 'AG 3665',
                'cal_date' => '2025-10-23',
                'valid_upto' => '2026-10-22',
                'unc' => '0.123',
                'acc' => '0.01',
                'traceability' => 'Transcal Technologies LLP',
                'material' => 'Steel',
                'description' => 'Precision angle block gauges (3°, 5°, 90° A, B, C, D blocks).',
                'is_active' => true,
                'created_by' => $adminId,
            ]
        );

        $std2Details = [
            ['identifier' => 'PCSL_DM_09 3° Block', 'nominal_angle' => 3.0, 'angle_unit' => '°', 'std_value_current' => 3.00001, 'std_unc_current' => 0.00012, 'std_value_previous' => 3.00000, 'drift' => 0.00001, 'material_grade' => 'Steel Grade 0', 'sort_order' => 1],
            ['identifier' => 'PCSL_DM_09 5° Block', 'nominal_angle' => 5.0, 'angle_unit' => '°', 'std_value_current' => 5.00002, 'std_unc_current' => 0.00012, 'std_value_previous' => 5.00001, 'drift' => 0.00001, 'material_grade' => 'Steel Grade 0', 'sort_order' => 2],
            ['identifier' => 'PCSL_DM_09 90° Block A', 'nominal_angle' => 90.0, 'angle_unit' => '°', 'std_value_current' => 90.00005, 'std_unc_current' => 0.00012, 'std_value_previous' => 90.00003, 'drift' => 0.00002, 'material_grade' => 'Steel Grade 0', 'sort_order' => 3],
            ['identifier' => 'PCSL_DM_09 90° Block B', 'nominal_angle' => 90.0, 'angle_unit' => '°', 'std_value_current' => 90.00004, 'std_unc_current' => 0.00012, 'std_value_previous' => 90.00002, 'drift' => 0.00002, 'material_grade' => 'Steel Grade 0', 'sort_order' => 4],
            ['identifier' => 'PCSL_DM_09 90° Block C', 'nominal_angle' => 90.0, 'angle_unit' => '°', 'std_value_current' => 90.00006, 'std_unc_current' => 0.00012, 'std_value_previous' => 90.00004, 'drift' => 0.00002, 'material_grade' => 'Steel Grade 0', 'sort_order' => 5],
            ['identifier' => 'PCSL_DM_09 90° Block D', 'nominal_angle' => 90.0, 'angle_unit' => '°', 'std_value_current' => 90.00003, 'std_unc_current' => 0.00012, 'std_value_previous' => 90.00002, 'drift' => 0.00001, 'material_grade' => 'Steel Grade 0', 'sort_order' => 6],
        ];

        foreach ($std2Details as $d) {
            AngleStandardDetail::firstOrCreate(
                ['angle_standard_id' => $std2->id, 'identifier' => $d['identifier']],
                $d
            );
        }

        // 3. Digital Angle Protractor (Ref 23)
        $std3 = AngleStandard::firstOrCreate(
            ['sr_id_no' => 'PCSL_DM_23'],
            [
                'ref_no' => '23',
                'use_range' => '0 - 90 ˚',
                'name' => 'Digital Angle Protractor',
                'serial_no' => '3110200464',
                'certificate_no' => 'M-221130-2-14',
                'cal_date' => '2025-10-23',
                'valid_upto' => '2026-10-22',
                'unc' => '2.9',
                'acc' => '1',
                'traceability' => 'Transcal Technologies LLP',
                'material' => 'Steel',
                'description' => 'Digital angle protractor calibration standard with 0 - 90 degree range.',
                'is_active' => true,
                'created_by' => $adminId,
            ]
        );

        $std3Details = [
            ['identifier' => 'PCSL_DM_23 Point 0°', 'nominal_angle' => 0.0, 'angle_unit' => '°', 'std_value_current' => 0.0000, 'std_unc_current' => 0.0029, 'std_value_previous' => 0.0000, 'drift' => 0.0000, 'material_grade' => 'Steel Grade 1', 'sort_order' => 1],
            ['identifier' => 'PCSL_DM_23 Point 15°', 'nominal_angle' => 15.0, 'angle_unit' => '°', 'std_value_current' => 15.0003, 'std_unc_current' => 0.0029, 'std_value_previous' => 15.0001, 'drift' => 0.0002, 'material_grade' => 'Steel Grade 1', 'sort_order' => 2],
            ['identifier' => 'PCSL_DM_23 Point 30°', 'nominal_angle' => 30.0, 'angle_unit' => '°', 'std_value_current' => 30.0004, 'std_unc_current' => 0.0029, 'std_value_previous' => 30.0002, 'drift' => 0.0002, 'material_grade' => 'Steel Grade 1', 'sort_order' => 3],
            ['identifier' => 'PCSL_DM_23 Point 45°', 'nominal_angle' => 45.0, 'angle_unit' => '°', 'std_value_current' => 45.0005, 'std_unc_current' => 0.0029, 'std_value_previous' => 45.0002, 'drift' => 0.0003, 'material_grade' => 'Steel Grade 1', 'sort_order' => 4],
            ['identifier' => 'PCSL_DM_23 Point 60°', 'nominal_angle' => 60.0, 'angle_unit' => '°', 'std_value_current' => 60.0006, 'std_unc_current' => 0.0029, 'std_value_previous' => 60.0003, 'drift' => 0.0003, 'material_grade' => 'Steel Grade 1', 'sort_order' => 5],
            ['identifier' => 'PCSL_DM_23 Point 75°', 'nominal_angle' => 75.0, 'angle_unit' => '°', 'std_value_current' => 75.0004, 'std_unc_current' => 0.0029, 'std_value_previous' => 75.0001, 'drift' => 0.0003, 'material_grade' => 'Steel Grade 1', 'sort_order' => 6],
            ['identifier' => 'PCSL_DM_23 Point 90°', 'nominal_angle' => 90.0, 'angle_unit' => '°', 'std_value_current' => 90.0007, 'std_unc_current' => 0.0029, 'std_value_previous' => 90.0004, 'drift' => 0.0003, 'material_grade' => 'Steel Grade 1', 'sort_order' => 7],
        ];

        foreach ($std3Details as $d) {
            AngleStandardDetail::firstOrCreate(
                ['angle_standard_id' => $std3->id, 'identifier' => $d['identifier']],
                $d
            );
        }
    }
}
