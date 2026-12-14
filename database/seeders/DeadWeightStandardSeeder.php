<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DeadWeightStandard;
use App\Models\DeadWeightDetail;
use App\Models\User;
use Carbon\Carbon;

class DeadWeightStandardSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first() ?? User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password'),
        ]);

        $createdBy = $admin->id;

        // Standards from Reprot Tab Columns O to X
        $standardsData = [
            [
                'use_range' => '1mg- 200g',
                'name' => 'Weight Set',
                'sr_id_no' => '6667/PCSL_MS_05',
                'class' => 'E1',
                'valid_upto' => '2026-10-17',
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'description' => 'E1 Class Weight Set (1mg - 200g)',
                'is_active' => true,
                'created_by' => $createdBy,
            ],
            [
                'use_range' => '1mg- 200g',
                'name' => 'Weight Set',
                'sr_id_no' => '6732/PCSL_MS_06',
                'class' => 'E2',
                'valid_upto' => '2026-10-30',
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'description' => 'E2 Class Weight Set (1mg - 200g)',
                'is_active' => true,
                'created_by' => $createdBy,
            ],
            [
                'use_range' => '1000g',
                'name' => 'Standard Weight',
                'sr_id_no' => '4816/PCSL_MS_09',
                'class' => 'E2',
                'valid_upto' => '2026-10-17',
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'description' => 'E2 Class Standard Weight 1000g',
                'is_active' => true,
                'created_by' => $createdBy,
            ],
            [
                'use_range' => '2000g',
                'name' => 'Standard Weight',
                'sr_id_no' => '4170/PCSL_MS_10',
                'class' => 'E2',
                'valid_upto' => '2026-10-17',
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'description' => 'E2 Class Standard Weight 2000g',
                'is_active' => true,
                'created_by' => $createdBy,
            ],
            [
                'use_range' => '5000g',
                'name' => 'Standard Weight',
                'sr_id_no' => '4200/PCSL_MS_11',
                'class' => 'E2',
                'valid_upto' => '2026-10-17',
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'description' => 'E2 Class Standard Weight 5000g',
                'is_active' => true,
                'created_by' => $createdBy,
            ],
            [
                'use_range' => '10000g',
                'name' => 'Standard Weight',
                'sr_id_no' => '2179/PCSL_MS_15',
                'class' => 'F1',
                'valid_upto' => '2026-10-30',
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'description' => 'F1 Class Standard Weight 10000g',
                'is_active' => true,
                'created_by' => $createdBy,
            ],
            [
                'use_range' => '10000g(50kg)',
                'name' => 'Standard Weight',
                'sr_id_no' => 'PCSL_MS_35-39',
                'class' => 'F2',
                'valid_upto' => '2026-11-01',
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'description' => 'F2 Class Standard Weight 10000g(50kg set)',
                'is_active' => true,
                'created_by' => $createdBy,
            ],
            [
                'use_range' => '500g-10000g',
                'name' => 'Standard Weight',
                'sr_id_no' => 'PCSL_MS_12',
                'class' => 'M3',
                'valid_upto' => '2026-10-30',
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'description' => 'M3 Class Standard Weight 500g-10000g',
                'is_active' => true,
                'created_by' => $createdBy,
            ],
            [
                'use_range' => '10000g(10NOS)',
                'name' => 'Standard Weight',
                'sr_id_no' => 'PCSL_MS_13',
                'class' => 'M1',
                'valid_upto' => '2026-10-30',
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'description' => 'M1 Class Standard Weight 10000g(10NOS)',
                'is_active' => true,
                'created_by' => $createdBy,
            ],
            [
                'use_range' => '500g',
                'name' => 'Standard Weight',
                'sr_id_no' => '11766/PCSL_MS_18',
                'class' => 'F1',
                'valid_upto' => '2026-10-31',
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'description' => 'F1 Class Standard Weight 500g',
                'is_active' => true,
                'created_by' => $createdBy,
            ],
            [
                'use_range' => '10000g',
                'name' => 'Standard Weight',
                'sr_id_no' => '1021/PCSL_MS_08',
                'class' => 'E2',
                'valid_upto' => '2026-10-17',
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'description' => 'E2 Class Standard Weight 10000g',
                'is_active' => true,
                'created_by' => $createdBy,
            ],
            [
                'use_range' => '1mg- 200g',
                'name' => 'Digital Weighing Balance',
                'sr_id_no' => 'D316300433/PCSL_MS_01',
                'class' => null,
                'valid_upto' => '2026-10-30',
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'description' => 'Digital Weighing Balance 1mg- 200g',
                'is_active' => true,
                'created_by' => $createdBy,
            ],
            [
                'use_range' => '201g-1kg',
                'name' => 'Digital Weighing Balance',
                'sr_id_no' => 'D482641044/PCSL_MS_02',
                'class' => null,
                'valid_upto' => '2026-10-30',
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'description' => 'Digital Weighing Balance 201g-1kg',
                'is_active' => true,
                'created_by' => $createdBy,
            ],
            [
                'use_range' => '200g-5kg',
                'name' => 'Digital Weighing Balance',
                'sr_id_no' => 'D446842331/PCSL_MS_03',
                'class' => null,
                'valid_upto' => '2026-10-30',
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'description' => 'Digital Weighing Balance 200g-5kg',
                'is_active' => true,
                'created_by' => $createdBy,
            ],
            [
                'use_range' => '6 - 32kg',
                'name' => 'Digital Weighing Balance',
                'sr_id_no' => 'D442001591/PCSL_MS_04',
                'class' => null,
                'valid_upto' => '2026-10-30',
                'traceability' => 'TransCal Technologies LLP,Bengaluru',
                'description' => 'Digital Weighing Balance 6 - 32kg',
                'is_active' => true,
                'created_by' => $createdBy,
            ],
        ];

        $standardsMap = [];
        foreach ($standardsData as $data) {
            $standard = DeadWeightStandard::updateOrCreate(
                ['sr_id_no' => $data['sr_id_no']],
                $data
            );
            $standardsMap[$data['sr_id_no']] = $standard;
        }

        // STD Tab Weight Details data
        $weightDetails = [
            // 6667/PCSL_MS_05 (Class E1)
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 1, 'denom' => 0.001, 'lc' => '0.00001', 'current' => 0.001001, 'unc' => 0.000001, 'prev' => 0.001002, 'drift' => -0.000001, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.000006'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 2, 'denom' => 0.002, 'lc' => '0.00001', 'current' => 0.001999, 'unc' => 0.000001, 'prev' => 0.002, 'drift' => -0.000001, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.000006'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 3, 'denom' => 0.002, 'lc' => '0.00001', 'current' => 0.002002, 'unc' => 0.000001, 'prev' => 0.002002, 'drift' => 0, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.000006'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 4, 'denom' => 0.005, 'lc' => '0.00001', 'current' => 0.004999, 'unc' => 0.000001, 'prev' => 0.005, 'drift' => -0.000001, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.000006'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 5, 'denom' => 0.01, 'lc' => '0.00001', 'current' => 0.100002, 'unc' => 0.000001, 'prev' => 0.10001, 'drift' => -0.000008, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.000008'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 6, 'denom' => 0.02, 'lc' => '0.00001', 'current' => 0.020001, 'unc' => 0.000001, 'prev' => 0.020002, 'drift' => -0.000001, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.00001'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 7, 'denom' => 0.02, 'lc' => '0.00001', 'current' => 0.020001, 'unc' => 0.000001, 'prev' => 0.020002, 'drift' => -0.000001, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.00001'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 8, 'denom' => 0.05, 'lc' => '0.00001', 'current' => 0.050001, 'unc' => 0.000001, 'prev' => 0.050002, 'drift' => -0.000001, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.000012'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 9, 'denom' => 0.1, 'lc' => '0.00001', 'current' => 0.100001, 'unc' => 0.000001, 'prev' => 0.100002, 'drift' => -0.000001, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.000016'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 10, 'denom' => 0.2, 'lc' => '0.00001', 'current' => 0.200003, 'unc' => 0.000001, 'prev' => 0.200004, 'drift' => -0.000001, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.00002'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 11, 'denom' => 0.2, 'lc' => '0.00001', 'current' => 0.200005, 'unc' => 0.000001, 'prev' => 0.200003, 'drift' => 0.000002, 'class' => 'E2', 'sr_id' => '6667/PCSL_MS_06', 'cmc' => '0.00002'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 12, 'denom' => 0.5, 'lc' => '0.00001', 'current' => 0.500003, 'unc' => 0.000002, 'prev' => 0.500002, 'drift' => 0.000001, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.000025'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 13, 'denom' => 1.0, 'lc' => '0.00001', 'current' => 1.000002, 'unc' => 0.000002, 'prev' => 1.000003, 'drift' => -0.000001, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.00003'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 14, 'denom' => 2.0, 'lc' => '0.00001', 'current' => 2.000007, 'unc' => 0.000003, 'prev' => 2.000003, 'drift' => 0.000004, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.00004'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 15, 'denom' => 2.0, 'lc' => '0.00001', 'current' => 2.000001, 'unc' => 0.000003, 'prev' => 2.000004, 'drift' => -0.000003, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.00004'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 16, 'denom' => 5.0, 'lc' => '0.00001', 'current' => 5.000011, 'unc' => 0.000004, 'prev' => 5.000008, 'drift' => 0.000003, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.00005'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 17, 'denom' => 10.0, 'lc' => '0.00001', 'current' => 10.00001, 'unc' => 0.000005, 'prev' => 10.000011, 'drift' => -0.000001, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.00006'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 18, 'denom' => 20.0, 'lc' => '0.00001', 'current' => 19.999991, 'unc' => 0.000005, 'prev' => 19.99999, 'drift' => 0.000001, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.00008'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 19, 'denom' => 20.0, 'lc' => '0.00001', 'current' => 19.999992, 'unc' => 0.000005, 'prev' => 19.999992, 'drift' => 0, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.00008'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 20, 'denom' => 50.0, 'lc' => '0.00001', 'current' => 50.000002, 'unc' => 0.00001, 'prev' => 50.000001, 'drift' => 0.000001, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.0001'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 21, 'denom' => 100.0, 'lc' => '0.00001', 'current' => 100.00003, 'unc' => 0.00002, 'prev' => 100.00003, 'drift' => 0, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.00002'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 22, 'denom' => 200.0, 'lc' => '0.0001', 'current' => 200.00007, 'unc' => 0.00003, 'prev' => 200.00007, 'drift' => 0, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.0003'],
            ['sr_id_no' => '6667/PCSL_MS_05', 'no' => 23, 'denom' => 200.0, 'lc' => '0.0001', 'current' => 200.00006, 'unc' => 0.00003, 'prev' => 200.00005, 'drift' => 0.00001, 'class' => 'E1', 'sr_id' => '6667/PCSL_MS_05', 'cmc' => '0.0003'],

            // 6732/PCSL_MS_06 (Class E2)
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 1, 'denom' => 0.001, 'lc' => '0.00001', 'current' => 0.001004, 'unc' => 0.000001, 'prev' => 0.001005, 'drift' => -0.000001, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.000006'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 2, 'denom' => 0.002, 'lc' => '0.00001', 'current' => 0.002001, 'unc' => 0.000001, 'prev' => 0.002003, 'drift' => -0.000002, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.000006'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 3, 'denom' => 0.002, 'lc' => '0.00001', 'current' => 0.002002, 'unc' => 0.000001, 'prev' => 0.002003, 'drift' => -0.000001, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.000006'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 4, 'denom' => 0.005, 'lc' => '0.00001', 'current' => 0.005005, 'unc' => 0.000001, 'prev' => 0.005004, 'drift' => 0.000001, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.000006'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 5, 'denom' => 0.01, 'lc' => '0.00001', 'current' => 0.010003, 'unc' => 0.000001, 'prev' => 0.010003, 'drift' => 0, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.000008'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 6, 'denom' => 0.02, 'lc' => '0.00001', 'current' => 0.020007, 'unc' => 0.000001, 'prev' => 0.020007, 'drift' => 0, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.00001'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 7, 'denom' => 0.02, 'lc' => '0.00001', 'current' => 0.020003, 'unc' => 0.000001, 'prev' => 0.020003, 'drift' => 0, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.00001'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 8, 'denom' => 0.05, 'lc' => '0.00001', 'current' => 0.050009, 'unc' => 0.000001, 'prev' => 0.05001, 'drift' => -0.000001, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.000012'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 9, 'denom' => 0.1, 'lc' => '0.00001', 'current' => 0.100014, 'unc' => 0.000001, 'prev' => 0.100013, 'drift' => 0.000001, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.000016'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 10, 'denom' => 0.2, 'lc' => '0.00001', 'current' => 0.200012, 'unc' => 0.000001, 'prev' => 0.200012, 'drift' => 0, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.00002'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 11, 'denom' => 0.2, 'lc' => '0.00001', 'current' => 0.200011, 'unc' => 0.000001, 'prev' => 0.200011, 'drift' => 0, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.00002'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 12, 'denom' => 0.5, 'lc' => '0.00001', 'current' => 0.500011, 'unc' => 0.000002, 'prev' => 0.500013, 'drift' => -0.000002, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.000025'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 13, 'denom' => 1.0, 'lc' => '0.00001', 'current' => 1.000015, 'unc' => 0.000002, 'prev' => 1.000015, 'drift' => 0, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.00003'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 14, 'denom' => 2.0, 'lc' => '0.00001', 'current' => 2.000016, 'unc' => 0.000003, 'prev' => 2.000016, 'drift' => 0, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.00004'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 15, 'denom' => 2.0, 'lc' => '0.00001', 'current' => 2.000006, 'unc' => 0.000003, 'prev' => 2.000006, 'drift' => 0, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.00004'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 16, 'denom' => 5.0, 'lc' => '0.00001', 'current' => 4.999995, 'unc' => 0.000004, 'prev' => 4.999993, 'drift' => 0.000002, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.00005'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 17, 'denom' => 10.0, 'lc' => '0.00001', 'current' => 9.999999, 'unc' => 0.000005, 'prev' => 10.000001, 'drift' => -0.000002, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.00006'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 18, 'denom' => 20.0, 'lc' => '0.00001', 'current' => 20.000011, 'unc' => 0.000005, 'prev' => 20.000012, 'drift' => -0.000001, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.00008'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 19, 'denom' => 20.0, 'lc' => '0.00001', 'current' => 20.000006, 'unc' => 0.000005, 'prev' => 20.000003, 'drift' => 0.000003, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.00008'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 20, 'denom' => 50.0, 'lc' => '0.00001', 'current' => 50.00008, 'unc' => 0.00001, 'prev' => 50.00003, 'drift' => 0.00005, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.0001'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 21, 'denom' => 100.0, 'lc' => '0.00001', 'current' => 100.00013, 'unc' => 0.00002, 'prev' => 100.0001, 'drift' => 0.00003, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.00002'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 22, 'denom' => 200.0, 'lc' => '0.0001', 'current' => 200.00007, 'unc' => 0.00003, 'prev' => 200.00005, 'drift' => 0.00002, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.0003'],
            ['sr_id_no' => '6732/PCSL_MS_06', 'no' => 23, 'denom' => 200.0, 'lc' => '0.0001', 'current' => 200.00011, 'unc' => 0.00003, 'prev' => 200.00009, 'drift' => 0.00002, 'class' => 'E2', 'sr_id' => '6732/PCSL_MS_06', 'cmc' => '0.0003'],

            // 1021/PCSL_MS_08 (Row 68)
            ['sr_id_no' => '1021/PCSL_MS_08', 'no' => 1, 'denom' => 10000.0, 'lc' => '0.1', 'current' => 9999.992, 'unc' => 0.003, 'prev' => 10000.0, 'drift' => -0.008, 'class' => 'E2', 'sr_id' => '1021/PCSL_MS_08', 'cmc' => '0.05'],

            // 4816/PCSL_MS_09 (Row 69)
            ['sr_id_no' => '4816/PCSL_MS_09', 'no' => 1, 'denom' => 1000.0, 'lc' => '0.001', 'current' => 1000.00032, 'unc' => 0.00015, 'prev' => 1000.00032, 'drift' => 0, 'class' => 'E2', 'sr_id' => '4816/PCSL_MS_09', 'cmc' => '0.0016'],

            // 4170/PCSL_MS_10 (Row 70)
            ['sr_id_no' => '4170/PCSL_MS_10', 'no' => 1, 'denom' => 2000.0, 'lc' => '0.01', 'current' => 1999.999, 'unc' => 0.001, 'prev' => 1999.999, 'drift' => 0, 'class' => 'E2', 'sr_id' => '4170/PCSL_MS_10', 'cmc' => '0.003'],

            // 4200/PCSL_MS_11 (Row 71)
            ['sr_id_no' => '4200/PCSL_MS_11', 'no' => 1, 'denom' => 5000.0, 'lc' => '0.01', 'current' => 5000.001, 'unc' => 0.002, 'prev' => 5000.002, 'drift' => -0.001, 'class' => 'E2', 'sr_id' => '4200/PCSL_MS_11', 'cmc' => '0.008'],

            // PCSL_MS_35-39 (Rows 73-77)
            ['sr_id_no' => 'PCSL_MS_35-39', 'no' => 1, 'denom' => 10000.0, 'lc' => '0.1', 'current' => 10000.002, 'unc' => 0.003, 'prev' => 10000.0, 'drift' => 0.002, 'class' => 'F2', 'sr_id' => '5924/PCSL_MS_35', 'cmc' => '0.05'],
            ['sr_id_no' => 'PCSL_MS_35-39', 'no' => 2, 'denom' => 10000.0, 'lc' => '0.1', 'current' => 10000.006, 'unc' => 0.003, 'prev' => 10000.0, 'drift' => 0.006, 'class' => 'F2', 'sr_id' => '5925/PCSL_MS_36', 'cmc' => '0.05'],
            ['sr_id_no' => 'PCSL_MS_35-39', 'no' => 3, 'denom' => 10000.0, 'lc' => '0.1', 'current' => 10000.014, 'unc' => 0.003, 'prev' => 10000.0, 'drift' => 0.014, 'class' => 'F2', 'sr_id' => '5926/PCSL_MS_37', 'cmc' => '0.05'],
            ['sr_id_no' => 'PCSL_MS_35-39', 'no' => 4, 'denom' => 10000.0, 'lc' => '0.1', 'current' => 10000.01, 'unc' => 0.003, 'prev' => 10000.0, 'drift' => 0.01, 'class' => 'F2', 'sr_id' => '5927/PCSL_MS_38', 'cmc' => '0.05'],
            ['sr_id_no' => 'PCSL_MS_35-39', 'no' => 5, 'denom' => 10000.0, 'lc' => '0.1', 'current' => 10000.015, 'unc' => 0.003, 'prev' => 10000.0, 'drift' => 0.015, 'class' => 'F2', 'sr_id' => '5923/PCSL_MS_39', 'cmc' => '0.05'],

            // 11766/PCSL_MS_18 (Row 79)
            ['sr_id_no' => '11766/PCSL_MS_18', 'no' => 1, 'denom' => 500.0, 'lc' => '0.001', 'current' => 500.00099, 'unc' => 0.00082, 'prev' => 500.00099, 'drift' => 0, 'class' => 'F1', 'sr_id' => '11766/PCSL_MS_18', 'cmc' => '0.0008'],
        ];

        foreach ($weightDetails as $index => $w) {
            $parent = $standardsMap[$w['sr_id_no']] ?? null;
            if ($parent) {
                // Denomination label
                $unit = 'g';
                $denomVal = $w['denom'];
                $identifier = ($w['sr_id'] ? $w['sr_id'] . ' ' : '') . ($denomVal < 1 ? ($denomVal * 1000) . 'mg' : $denomVal . 'g');

                DeadWeightDetail::create([
                    'dead_weight_standard_id' => $parent->id,
                    'identifier' => $identifier,
                    'denomination' => $denomVal,
                    'weight' => $denomVal,
                    'weight_unit' => $unit,
                    'lc_std_balance' => $w['lc'],
                    'std_value_current' => $w['current'],
                    'std_unc_current' => $w['unc'],
                    'std_value_previous' => $w['prev'],
                    'drift' => $w['drift'],
                    'class' => $w['class'],
                    'sr_id' => $w['sr_id'],
                    'cmc' => $w['cmc'],
                    'sort_order' => $w['no'] ?? ($index + 1),
                ]);
            }
        }
    }
}
