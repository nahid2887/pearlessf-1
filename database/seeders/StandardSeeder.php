<?php
// database/seeders/StandardSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StandardSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks
        Schema::disableForeignKeyConstraints();
        DB::table('standards')->truncate();
        Schema::enableForeignKeyConstraints();

        $standards = [
            [
                'name' => 'Weighing Balance',
                'slug' => 'weighing-balance',
                'description' => 'Calibration standard for analytical and precision weighing balances. Includes procedures for linearity, repeatability, and eccentricity tests.',
                'icon' => 'fas fa-weight-hanging',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Temperature',
                'slug' => 'temperature',
                'description' => 'Calibration standard for temperature measuring devices including thermocouples, RTDs, and infrared thermometers.',
                'icon' => 'fas fa-thermometer-half',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Pressure',
                'slug' => 'pressure',
                'description' => 'Calibration standard for pressure gauges, transmitters, and barometers.',
                'icon' => 'fas fa-tachometer-alt',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Mass',
                'slug' => 'mass',
                'description' => 'Calibration standard for mass measurements using reference weights.',
                'icon' => 'fas fa-balance-scale',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Volume',
                'slug' => 'volume',
                'description' => 'Calibration standard for volumetric glassware and pipettes.',
                'icon' => 'fas fa-flask',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Electrical',
                'slug' => 'electrical',
                'description' => 'Calibration standard for multimeters, oscilloscopes, and power supplies.',
                'icon' => 'fas fa-bolt',
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Humidity',
                'slug' => 'humidity',
                'description' => 'Calibration standard for hygrometers and humidity chambers.',
                'icon' => 'fas fa-tint',
                'is_active' => true,
                'sort_order' => 7,
            ],
        ];

        // Get admin user ID (first admin user)
        $adminId = DB::table('users')->where('role', 'admin')->value('id') ?? 1;

        foreach ($standards as $standard) {
            DB::table('standards')->insert([
                'name' => $standard['name'],
                'slug' => $standard['slug'],
                'description' => $standard['description'],
                'icon' => $standard['icon'],
                'is_active' => $standard['is_active'],
                'sort_order' => $standard['sort_order'],
                'created_by' => $adminId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('✅ Standards seeded successfully!');
    }
}
