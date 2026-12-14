<?php

namespace Database\Seeders;

use App\Models\CaliperStandard;
use App\Models\CaliperTestData;
use App\Models\ReferenceStandard;
use Illuminate\Database\Seeder;

class CaliperStandardSeeder extends Seeder
{
    public function run(): void
    {
        // Reference Standard for Digital Calipers
        ReferenceStandard::firstOrCreate(
            ['reference_standard' => 'IS:3651-P1 & P2'],
            [
                'work_instruction_number' => 'DM-01',
                'description' => 'Specification for Vernier Calipers & Digital Calipers (IS:3651 Part 1 & Part 2)',
                'status' => 'active'
            ]
        );

        // 1. Slip Gauge Set (PCSL_DM_17) - 100mm Standard
        $standard1 = CaliperStandard::firstOrCreate(
            ['sr_id_no' => '4317 / PCSL_DM_17'],
            [
                'name' => 'Slip gauge Set',
                'equipment_name' => 'Slip Gauge Set (100mm Master)',
                'type' => 'Slip Gauge Set',
                'model_no' => 'Grade 0 / ISO 3650',
                'serial_no' => '4317',
                'manufacturer' => 'Mitutoyo / Standard Master',
                'calibration_date' => '2025-10-17',
                'valid_upto' => '2026-10-17',
                'range_min' => 0.0,
                'range_max' => 100.0,
                'unit' => 'mm',
                'resolution' => 0.01,
                'accuracy' => 0.09, // µm
                'expanded_uncertainty' => 0.57, // µm
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'work_order_no' => 'DM-01',
                'calibrated_by' => 'Md. Tufajjal Miah',
                'checked_by' => 'Afzal Hussain',
                'environment' => 'Temperature: 20.4°C, Relative Humidity: 50.7 %RH',
                'cal_procedure' => 'WI-DM-01',
                'ref_standard' => 'IS:3651-P1 & P2',
                'is_active' => true,
            ]
        );

        // 2. Slip Gauge Accessories (PCSL_DM_02)
        CaliperStandard::firstOrCreate(
            ['sr_id_no' => '885 / PCSL_DM_02'],
            [
                'name' => 'Slip Gauge Accessories',
                'equipment_name' => 'Slip Gauge Accessories Holder / Jaws',
                'type' => 'Accessories',
                'model_no' => 'Mitutoyo Holder',
                'serial_no' => '885',
                'manufacturer' => 'Mitutoyo',
                'calibration_date' => '2025-10-22',
                'valid_upto' => '2026-10-22',
                'range_min' => 0.0,
                'range_max' => 100.0,
                'unit' => 'mm',
                'resolution' => 0.01,
                'accuracy' => 0.60,
                'expanded_uncertainty' => 0.60,
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'is_active' => true,
            ]
        );

        // 3. Optical Parallel Set (PCSL_DM_11)
        CaliperStandard::firstOrCreate(
            ['sr_id_no' => 'PCSL_DM_11'],
            [
                'name' => 'Optical Parallel Set',
                'equipment_name' => 'Optical Parallel Set (Parallelism Master)',
                'type' => 'Optical Parallel',
                'model_no' => 'OP-12',
                'serial_no' => 'PCSL_DM_11',
                'manufacturer' => 'Mitutoyo',
                'calibration_date' => '2025-10-17',
                'valid_upto' => '2026-10-17',
                'range_min' => 0.0,
                'range_max' => 25.0,
                'unit' => 'mm',
                'resolution' => 0.01,
                'accuracy' => 0.18,
                'expanded_uncertainty' => 0.18,
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'is_active' => true,
            ]
        );

        // Populate test data points for 100mm, 150mm, 200mm, 300mm master set if empty or missing higher ranges
        $jsonFile = base_path('tests/caliper_points.json');
        if (file_exists($jsonFile)) {
            $points = json_decode(file_get_contents($jsonFile), true);
            foreach ($points as $pt) {
                CaliperTestData::firstOrCreate(
                    [
                        'caliper_standard_id' => $standard1->id,
                        'nominal_size' => $pt['nominal_size'],
                    ],
                    [
                        'point_number' => $pt['point_number'],
                        'deviation_um' => $pt['deviation_um'],
                        'deviation_mm' => $pt['deviation_mm'],
                        'standard_value' => $pt['standard_value'],
                        'slip_size_label' => $pt['slip_size_label'],
                    ]
                );
            }
        }

        // Additional points for 120mm, 150mm, 200mm, 250mm, 300mm combinations as per workbooks
        $extraPoints = [
            ['nominal' => 120.0, 'dev_um' => 0.68, 'label' => '100+20'],
            ['nominal' => 150.0, 'dev_um' => 0.92, 'label' => '100+50'],
            ['nominal' => 200.0, 'dev_um' => 1.24, 'label' => '100+100'],
            ['nominal' => 250.0, 'dev_um' => 1.55, 'label' => '100+100+50'],
            ['nominal' => 300.0, 'dev_um' => 1.85, 'label' => '100+100+100'],
        ];

        foreach ($extraPoints as $idx => $extra) {
            $nom = (float)$extra['nominal'];
            $devUm = (float)$extra['dev_um'];
            $devMm = $devUm / 1000.0;
            $stdVal = $nom + $devMm;

            CaliperTestData::firstOrCreate(
                [
                    'caliper_standard_id' => $standard1->id,
                    'nominal_size' => $nom,
                ],
                [
                    'point_number' => 123 + $idx,
                    'deviation_um' => $devUm,
                    'deviation_mm' => $devMm,
                    'standard_value' => $stdVal,
                    'slip_size_label' => $extra['label'],
                ]
            );
        }
    }
}
