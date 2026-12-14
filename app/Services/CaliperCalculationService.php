<?php

namespace App\Services;

class CaliperCalculationService
{
    /**
     * Standard test points by range
     */
    const DEFAULT_POINTS_BY_RANGE = [
        '100' => [
            ['nominal' => 1.0,   'std' => 1.00006, 'r1_ext' => 1.0, 'r2_ext' => 1.0, 'r3_ext' => 1.0, 'r1_int' => 1.0, 'r2_int' => 1.0, 'r3_int' => 1.0],
            ['nominal' => 2.0,   'std' => 1.99991, 'r1_ext' => 2.0, 'r2_ext' => 2.0, 'r3_ext' => 2.0, 'r1_int' => 2.0, 'r2_int' => 2.0, 'r3_int' => 2.0],
            ['nominal' => 5.0,   'std' => 5.00006, 'r1_ext' => 5.0, 'r2_ext' => 5.0, 'r3_ext' => 5.0, 'r1_int' => 5.0, 'r2_int' => 5.0, 'r3_int' => 5.0],
            ['nominal' => 10.0,  'std' => 10.00011, 'r1_ext' => 10.0, 'r2_ext' => 10.0, 'r3_ext' => 10.0, 'r1_int' => 10.0, 'r2_int' => 10.0, 'r3_int' => 10.0],
            ['nominal' => 15.0,  'std' => 15.00009, 'r1_ext' => 15.0, 'r2_ext' => 15.0, 'r3_ext' => 15.0, 'r1_int' => 15.0, 'r2_int' => 15.0, 'r3_int' => 15.0],
            ['nominal' => 20.0,  'std' => 20.00007, 'r1_ext' => 20.0, 'r2_ext' => 20.0, 'r3_ext' => 20.0, 'r1_int' => 20.0, 'r2_int' => 20.0, 'r3_int' => 20.0],
            ['nominal' => 30.0,  'std' => 30.00018, 'r1_ext' => 30.0, 'r2_ext' => 30.0, 'r3_ext' => 30.0, 'r1_int' => 30.0, 'r2_int' => 30.0, 'r3_int' => 30.0],
            ['nominal' => 50.0,  'std' => 50.00000, 'r1_ext' => 50.0, 'r2_ext' => 50.0, 'r3_ext' => 50.0, 'r1_int' => 50.0, 'r2_int' => 50.0, 'r3_int' => 50.0],
            ['nominal' => 100.0, 'std' => 100.00061, 'r1_ext' => 100.0, 'r2_ext' => 100.0, 'r3_ext' => 100.0, 'r1_int' => 100.0, 'r2_int' => 100.0, 'r3_int' => 100.0],
        ],
        '150' => [
            ['nominal' => 1.0,   'std' => 1.00006, 'r1_ext' => 1.0, 'r2_ext' => 1.0, 'r3_ext' => 1.0, 'r1_int' => 1.0, 'r2_int' => 1.0, 'r3_int' => 1.0],
            ['nominal' => 2.0,   'std' => 1.99991, 'r1_ext' => 2.0, 'r2_ext' => 2.0, 'r3_ext' => 2.0, 'r1_int' => 2.0, 'r2_int' => 2.0, 'r3_int' => 2.0],
            ['nominal' => 5.0,   'std' => 5.00006, 'r1_ext' => 5.0, 'r2_ext' => 5.0, 'r3_ext' => 5.0, 'r1_int' => 5.0, 'r2_int' => 5.0, 'r3_int' => 5.0],
            ['nominal' => 10.0,  'std' => 10.00011, 'r1_ext' => 10.0, 'r2_ext' => 10.0, 'r3_ext' => 10.0, 'r1_int' => 10.0, 'r2_int' => 10.0, 'r3_int' => 10.0],
            ['nominal' => 15.0,  'std' => 15.00009, 'r1_ext' => 15.0, 'r2_ext' => 15.0, 'r3_ext' => 15.0, 'r1_int' => 15.0, 'r2_int' => 15.0, 'r3_int' => 15.0],
            ['nominal' => 20.0,  'std' => 20.00007, 'r1_ext' => 20.0, 'r2_ext' => 20.0, 'r3_ext' => 20.0, 'r1_int' => 20.0, 'r2_int' => 20.0, 'r3_int' => 20.0],
            ['nominal' => 30.0,  'std' => 30.00018, 'r1_ext' => 30.0, 'r2_ext' => 30.0, 'r3_ext' => 30.0, 'r1_int' => 30.0, 'r2_int' => 30.0, 'r3_int' => 30.0],
            ['nominal' => 50.0,  'std' => 50.00000, 'r1_ext' => 50.0, 'r2_ext' => 50.0, 'r3_ext' => 50.0, 'r1_int' => 50.0, 'r2_int' => 50.0, 'r3_int' => 50.0],
            ['nominal' => 100.0, 'std' => 100.00061, 'r1_ext' => 100.0, 'r2_ext' => 100.0, 'r3_ext' => 100.0, 'r1_int' => 100.0, 'r2_int' => 100.0, 'r3_int' => 100.0],
            ['nominal' => 120.0, 'std' => 120.00068, 'r1_ext' => 120.0, 'r2_ext' => 120.0, 'r3_ext' => 120.0, 'r1_int' => 120.0, 'r2_int' => 120.0, 'r3_int' => 120.0],
            ['nominal' => 150.0, 'std' => 150.00092, 'r1_ext' => 150.0, 'r2_ext' => 150.0, 'r3_ext' => 150.0, 'r1_int' => 150.0, 'r2_int' => 150.0, 'r3_int' => 150.0],
        ],
        '200' => [
            ['nominal' => 1.0,   'std' => 1.00006, 'r1_ext' => 1.0, 'r2_ext' => 1.0, 'r3_ext' => 1.0, 'r1_int' => 1.0, 'r2_int' => 1.0, 'r3_int' => 1.0],
            ['nominal' => 2.0,   'std' => 1.99991, 'r1_ext' => 2.0, 'r2_ext' => 2.0, 'r3_ext' => 2.0, 'r1_int' => 2.0, 'r2_int' => 2.0, 'r3_int' => 2.0],
            ['nominal' => 5.0,   'std' => 5.00006, 'r1_ext' => 5.0, 'r2_ext' => 5.0, 'r3_ext' => 5.0, 'r1_int' => 5.0, 'r2_int' => 5.0, 'r3_int' => 5.0],
            ['nominal' => 10.0,  'std' => 10.00011, 'r1_ext' => 10.0, 'r2_ext' => 10.0, 'r3_ext' => 10.0, 'r1_int' => 10.0, 'r2_int' => 10.0, 'r3_int' => 10.0],
            ['nominal' => 15.0,  'std' => 15.00009, 'r1_ext' => 15.0, 'r2_ext' => 15.0, 'r3_ext' => 15.0, 'r1_int' => 15.0, 'r2_int' => 15.0, 'r3_int' => 15.0],
            ['nominal' => 20.0,  'std' => 20.00007, 'r1_ext' => 20.0, 'r2_ext' => 20.0, 'r3_ext' => 20.0, 'r1_int' => 20.0, 'r2_int' => 20.0, 'r3_int' => 20.0],
            ['nominal' => 30.0,  'std' => 30.00018, 'r1_ext' => 30.0, 'r2_ext' => 30.0, 'r3_ext' => 30.0, 'r1_int' => 30.0, 'r2_int' => 30.0, 'r3_int' => 30.0],
            ['nominal' => 50.0,  'std' => 50.00000, 'r1_ext' => 50.0, 'r2_ext' => 50.0, 'r3_ext' => 50.0, 'r1_int' => 50.0, 'r2_int' => 50.0, 'r3_int' => 50.0],
            ['nominal' => 100.0, 'std' => 100.00061, 'r1_ext' => 100.0, 'r2_ext' => 100.0, 'r3_ext' => 100.0, 'r1_int' => 100.0, 'r2_int' => 100.0, 'r3_int' => 100.0],
            ['nominal' => 120.0, 'std' => 120.00068, 'r1_ext' => 120.0, 'r2_ext' => 120.0, 'r3_ext' => 120.0, 'r1_int' => 120.0, 'r2_int' => 120.0, 'r3_int' => 120.0],
            ['nominal' => 150.0, 'std' => 150.00092, 'r1_ext' => 150.0, 'r2_ext' => 150.0, 'r3_ext' => 150.0, 'r1_int' => 150.0, 'r2_int' => 150.0, 'r3_int' => 150.0],
            ['nominal' => 200.0, 'std' => 200.00124, 'r1_ext' => 200.0, 'r2_ext' => 200.0, 'r3_ext' => 200.0, 'r1_int' => 200.0, 'r2_int' => 200.0, 'r3_int' => 200.0],
        ],
        '300' => [
            ['nominal' => 1.0,   'std' => 1.00006, 'r1_ext' => 1.0, 'r2_ext' => 1.0, 'r3_ext' => 1.0, 'r1_int' => 1.0, 'r2_int' => 1.0, 'r3_int' => 1.0],
            ['nominal' => 2.0,   'std' => 1.99991, 'r1_ext' => 2.0, 'r2_ext' => 2.0, 'r3_ext' => 2.0, 'r1_int' => 2.0, 'r2_int' => 2.0, 'r3_int' => 2.0],
            ['nominal' => 5.0,   'std' => 5.00006, 'r1_ext' => 5.0, 'r2_ext' => 5.0, 'r3_ext' => 5.0, 'r1_int' => 5.0, 'r2_int' => 5.0, 'r3_int' => 5.0],
            ['nominal' => 10.0,  'std' => 10.00011, 'r1_ext' => 10.0, 'r2_ext' => 10.0, 'r3_ext' => 10.0, 'r1_int' => 10.0, 'r2_int' => 10.0, 'r3_int' => 10.0],
            ['nominal' => 15.0,  'std' => 15.00009, 'r1_ext' => 15.0, 'r2_ext' => 15.0, 'r3_ext' => 15.0, 'r1_int' => 15.0, 'r2_int' => 15.0, 'r3_int' => 15.0],
            ['nominal' => 20.0,  'std' => 20.00007, 'r1_ext' => 20.0, 'r2_ext' => 20.0, 'r3_ext' => 20.0, 'r1_int' => 20.0, 'r2_int' => 20.0, 'r3_int' => 20.0],
            ['nominal' => 30.0,  'std' => 30.00018, 'r1_ext' => 30.0, 'r2_ext' => 30.0, 'r3_ext' => 30.0, 'r1_int' => 30.0, 'r2_int' => 30.0, 'r3_int' => 30.0],
            ['nominal' => 50.0,  'std' => 50.00000, 'r1_ext' => 50.0, 'r2_ext' => 50.0, 'r3_ext' => 50.0, 'r1_int' => 50.0, 'r2_int' => 50.0, 'r3_int' => 50.0],
            ['nominal' => 100.0, 'std' => 100.00061, 'r1_ext' => 100.0, 'r2_ext' => 100.0, 'r3_ext' => 100.0, 'r1_int' => 100.0, 'r2_int' => 100.0, 'r3_int' => 100.0],
            ['nominal' => 120.0, 'std' => 120.00068, 'r1_ext' => 120.0, 'r2_ext' => 120.0, 'r3_ext' => 120.0, 'r1_int' => 120.0, 'r2_int' => 120.0, 'r3_int' => 120.0],
            ['nominal' => 150.0, 'std' => 150.00092, 'r1_ext' => 150.0, 'r2_ext' => 150.0, 'r3_ext' => 150.0, 'r1_int' => 150.0, 'r2_int' => 150.0, 'r3_int' => 150.0],
            ['nominal' => 200.0, 'std' => 200.00124, 'r1_ext' => 200.0, 'r2_ext' => 200.0, 'r3_ext' => 200.0, 'r1_int' => 200.0, 'r2_int' => 200.0, 'r3_int' => 200.0],
            ['nominal' => 300.0, 'std' => 300.00185, 'r1_ext' => 300.0, 'r2_ext' => 300.0, 'r3_ext' => 300.0, 'r1_int' => 300.0, 'r2_int' => 300.0, 'r3_int' => 300.0],
        ],
    ];

    const ALL_CALIPER_POINTS = [
        ['nominal' => 1.0,   'std' => 1.00006, 'r1_ext' => 1.0, 'r2_ext' => 1.0, 'r3_ext' => 1.0, 'r1_int' => 1.0, 'r2_int' => 1.0, 'r3_int' => 1.0],
        ['nominal' => 2.0,   'std' => 1.99991, 'r1_ext' => 2.0, 'r2_ext' => 2.0, 'r3_ext' => 2.0, 'r1_int' => 2.0, 'r2_int' => 2.0, 'r3_int' => 2.0],
        ['nominal' => 5.0,   'std' => 5.00006, 'r1_ext' => 5.0, 'r2_ext' => 5.0, 'r3_ext' => 5.0, 'r1_int' => 5.0, 'r2_int' => 5.0, 'r3_int' => 5.0],
        ['nominal' => 10.0,  'std' => 10.00011, 'r1_ext' => 10.0, 'r2_ext' => 10.0, 'r3_ext' => 10.0, 'r1_int' => 10.0, 'r2_int' => 10.0, 'r3_int' => 10.0],
        ['nominal' => 15.0,  'std' => 15.00009, 'r1_ext' => 15.0, 'r2_ext' => 15.0, 'r3_ext' => 15.0, 'r1_int' => 15.0, 'r2_int' => 15.0, 'r3_int' => 15.0],
        ['nominal' => 20.0,  'std' => 20.00007, 'r1_ext' => 20.0, 'r2_ext' => 20.0, 'r3_ext' => 20.0, 'r1_int' => 20.0, 'r2_int' => 20.0, 'r3_int' => 20.0],
        ['nominal' => 25.0,  'std' => 25.00020, 'r1_ext' => 25.0, 'r2_ext' => 25.0, 'r3_ext' => 25.0, 'r1_int' => 25.0, 'r2_int' => 25.0, 'r3_int' => 25.0],
        ['nominal' => 30.0,  'std' => 30.00018, 'r1_ext' => 30.0, 'r2_ext' => 30.0, 'r3_ext' => 30.0, 'r1_int' => 30.0, 'r2_int' => 30.0, 'r3_int' => 30.0],
        ['nominal' => 40.0,  'std' => 40.00018, 'r1_ext' => 40.0, 'r2_ext' => 40.0, 'r3_ext' => 40.0, 'r1_int' => 40.0, 'r2_int' => 40.0, 'r3_int' => 40.0],
        ['nominal' => 50.0,  'std' => 50.00000, 'r1_ext' => 50.0, 'r2_ext' => 50.0, 'r3_ext' => 50.0, 'r1_int' => 50.0, 'r2_int' => 50.0, 'r3_int' => 50.0],
        ['nominal' => 60.0,  'std' => 60.00036, 'r1_ext' => 60.0, 'r2_ext' => 60.0, 'r3_ext' => 60.0, 'r1_int' => 60.0, 'r2_int' => 60.0, 'r3_int' => 60.0],
        ['nominal' => 70.0,  'std' => 70.00041, 'r1_ext' => 70.0, 'r2_ext' => 70.0, 'r3_ext' => 70.0, 'r1_int' => 70.0, 'r2_int' => 70.0, 'r3_int' => 70.0],
        ['nominal' => 75.0,  'std' => 75.00034, 'r1_ext' => 75.0, 'r2_ext' => 75.0, 'r3_ext' => 75.0, 'r1_int' => 75.0, 'r2_int' => 75.0, 'r3_int' => 75.0],
        ['nominal' => 80.0,  'std' => 80.00047, 'r1_ext' => 80.0, 'r2_ext' => 80.0, 'r3_ext' => 80.0, 'r1_int' => 80.0, 'r2_int' => 80.0, 'r3_int' => 80.0],
        ['nominal' => 90.0,  'std' => 90.00050, 'r1_ext' => 90.0, 'r2_ext' => 90.0, 'r3_ext' => 90.0, 'r1_int' => 90.0, 'r2_int' => 90.0, 'r3_int' => 90.0],
        ['nominal' => 100.0, 'std' => 100.00061, 'r1_ext' => 100.0, 'r2_ext' => 100.0, 'r3_ext' => 100.0, 'r1_int' => 100.0, 'r2_int' => 100.0, 'r3_int' => 100.0],
        ['nominal' => 120.0, 'std' => 120.00068, 'r1_ext' => 120.0, 'r2_ext' => 120.0, 'r3_ext' => 120.0, 'r1_int' => 120.0, 'r2_int' => 120.0, 'r3_int' => 120.0],
        ['nominal' => 150.0, 'std' => 150.00092, 'r1_ext' => 150.0, 'r2_ext' => 150.0, 'r3_ext' => 150.0, 'r1_int' => 150.0, 'r2_int' => 150.0, 'r3_int' => 150.0],
        ['nominal' => 200.0, 'std' => 200.00124, 'r1_ext' => 200.0, 'r2_ext' => 200.0, 'r3_ext' => 200.0, 'r1_int' => 200.0, 'r2_int' => 200.0, 'r3_int' => 200.0],
        ['nominal' => 250.0, 'std' => 250.00155, 'r1_ext' => 250.0, 'r2_ext' => 250.0, 'r3_ext' => 250.0, 'r1_int' => 250.0, 'r2_int' => 250.0, 'r3_int' => 250.0],
        ['nominal' => 300.0, 'std' => 300.00185, 'r1_ext' => 300.0, 'r2_ext' => 300.0, 'r3_ext' => 300.0, 'r1_int' => 300.0, 'r2_int' => 300.0, 'r3_int' => 300.0],
    ];

    /**
     * Get nominal points filtered between Min and Max range, with optional target count
     *
     * @param float $minRange
     * @param float $maxRange
     * @param int|null $targetCount
     * @return array
     */
    public static function getPointsForRange(float $minRange = 0.0, float $maxRange = 100.0, ?int $targetCount = null): array
    {
        // If standard 100, 150, 200, 300 mm with min=0 and no custom count
        if ($minRange == 0.0 && $targetCount === null) {
            $key = (string)(int)$maxRange;
            if (isset(self::DEFAULT_POINTS_BY_RANGE[$key])) {
                return self::DEFAULT_POINTS_BY_RANGE[$key];
            }
        }

        $pool = [];
        foreach (self::ALL_CALIPER_POINTS as $pt) {
            if ($pt['nominal'] >= $minRange && $pt['nominal'] <= $maxRange) {
                $pool[] = $pt;
            }
        }

        // Ensure maxRange is in the pool
        $hasMax = false;
        foreach ($pool as $p) {
            if (abs($p['nominal'] - $maxRange) < 0.001) {
                $hasMax = true;
                break;
            }
        }
        if (!$hasMax && $maxRange > $minRange) {
            $pool[] = [
                'nominal' => $maxRange,
                'std' => $maxRange,
                'r1_ext' => $maxRange, 'r2_ext' => $maxRange, 'r3_ext' => $maxRange,
                'r1_int' => $maxRange, 'r2_int' => $maxRange, 'r3_int' => $maxRange
            ];
        }

        if ($targetCount === null) {
            $targetCount = 9;
        }

        $totalAvailable = count($pool);
        if ($totalAvailable <= $targetCount) {
            return $pool;
        }

        // Pick $targetCount evenly spaced points from pool, always keeping first and last
        $selected = [];
        $step = ($totalAvailable - 1) / ($targetCount - 1);
        for ($i = 0; $i < $targetCount; $i++) {
            $idx = (int)round($i * $step);
            if ($idx >= $totalAvailable) {
                $idx = $totalAvailable - 1;
            }
            // Avoid duplicate point
            if (empty($selected) || $selected[count($selected) - 1]['nominal'] != $pool[$idx]['nominal']) {
                $selected[] = $pool[$idx];
            }
        }

        // Ensure last point is exactly the maxRange point
        if (count($selected) > 0) {
            $selected[count($selected) - 1] = $pool[$totalAvailable - 1];
        }

        return $selected;
    }

    /**
     * Calculate Caliper Calibration Uncertainty strictly as per BAB / Excel Unc tab
     *
     * @param float $rangeMm Caliper maximum range (e.g. 100, 150, 200, 300)
     * @param float $leastCountMm Least Count in mm (e.g. 0.01 mm -> 10 µm)
     * @param array $maxPointReadings [R1, R2, R3] in mm at max range
     * @param float $masterUnc Measurement uncertainty stated in Master report (µm) (e.g. 0.57)
     * @param float $masterAcc Accuracy in µm (e.g. 0.09)
     * @param float $alphaUuc Thermal expansion coefficient of UUC (* 10^-6/K, e.g. 11.5)
     * @param float $alphaStd Thermal expansion coefficient of Standard (* 10^-6/K, e.g. 11.5)
     * @param float $tempLimit Lab specified temperature variation ±ΔT in °C (e.g. 1.0)
     * @param float $tempDeviceUnc Temp device overall RSS uncertainty in °C (e.g. 0.18)
     * @param float $k Coverage factor (default 2.0)
     * @return array
     */
    public static function calculateUncertainty(
        float $rangeMm = 100.0,
        float $leastCountMm = 0.01,
        array $maxPointReadings = [100.0, 100.0, 100.0],
        float $masterUnc = 0.57,
        float $masterAcc = 0.09,
        float $alphaUuc = 11.5,
        float $alphaStd = 11.5,
        float $tempLimit = 1.0,
        float $tempDeviceUnc = 0.18,
        float $k = 2.0
    ): array {
        $L_mtr = $rangeMm / 1000.0;
        $lc_um = $leastCountMm * 1000.0; // 0.01 mm -> 10 µm

        // Thermal differences
        $alpha_diff = abs($alphaUuc - $alphaStd);
        if ($alpha_diff == 0.0) {
            $alpha_diff = 0.2 * $alphaUuc; // 20% of alphaUuc when same material as per standard formula
        }
        $alpha_avg = ($alphaUuc + $alphaStd) / 2.0;

        // --- Type A Contribution ---
        $validReadings = array_filter($maxPointReadings, function ($v) {
            return is_numeric($v);
        });
        $n = count($validReadings);
        $UA = 0.0;
        $stdev_s = 0.0;
        $stdev_mean = 0.0;

        if ($n >= 2) {
            $mean = array_sum($validReadings) / $n;
            $sumSq = 0.0;
            foreach ($validReadings as $val) {
                $sumSq += pow($val - $mean, 2);
            }
            $stdev_s = sqrt($sumSq / ($n - 1)); // in mm
            $stdev_mean = $stdev_s / sqrt($n);   // in mm
            $UA = $stdev_mean * 1000.0;           // in µm
        }

        // --- Type B Contributions (in µm) ---
        // U1: Uncertainty of Masters (Normal, k=2)
        $u1 = $masterUnc / 2.0;

        // U2: Accuracy of Masters (Rectangular)
        $u2 = $masterAcc / sqrt(3.0);

        // U3: Resolution of UUC (Rectangular, limit = LC/2)
        $u3 = ($lc_um / 2.0) / sqrt(3.0);

        // U4: Soaking difference (20% of temp limit, Rectangular)
        // limit = 0.2 * tempLimit * alpha_avg * L_mtr
        $limit_u4 = (0.2 * $tempLimit) * $alpha_avg * $L_mtr;
        $u4 = $limit_u4 / sqrt(3.0);

        // U5: Difference in CTE (Rectangular)
        // limit = alpha_diff * tempLimit * L_mtr
        $limit_u5 = $alpha_diff * $tempLimit * $L_mtr;
        $u5 = $limit_u5 / sqrt(3.0);

        // U6: Temp measuring device uncertainty (Rectangular)
        // limit = tempDeviceUnc * alpha_diff * L_mtr
        $limit_u6 = $tempDeviceUnc * $alpha_diff * $L_mtr;
        $u6 = $limit_u6 / sqrt(3.0);

        // Combined Uncertainty (Uc in µm)
        $sum_sq = pow($u1, 2) + pow($u2, 2) + pow($u3, 2) + pow($u4, 2) + pow($u5, 2) + pow($u6, 2) + pow($UA, 2);
        $uc = sqrt($sum_sq);

        // Effective degrees of freedom (Welch-Satterthwaite)
        $veff = 100.0;
        if ($UA > 0) {
            $denom = pow($UA, 4) / ($n - 1);
            if ($denom > 0) {
                $veff = pow($uc, 4) / $denom;
            }
        }

        // Expanded Uncertainty U (in µm)
        $U = $k * $uc;

        return [
            'range_mm'             => $rangeMm,
            'least_count_um'       => $lc_um,
            'type_a_sd_mm'         => round($stdev_s, 6),
            'type_a_ua_um'         => round($UA, 4),
            'u1_masters_unc'       => round($u1, 4),
            'u2_masters_acc'       => round($u2, 4),
            'u3_uuc_resolution'    => round($u3, 4),
            'u4_thermal_soaking'   => round($u4, 4),
            'u5_thermal_cte_diff'  => round($u5, 4),
            'u6_temp_device'       => round($u6, 4),
            'combined_unc_uc'      => round($uc, 4),
            'effective_dof_veff'   => is_infinite($veff) ? 100 : round($veff, 2),
            'coverage_factor_k'    => $k,
            'expanded_uncertainty' => round($U, 2), // e.g. 5.92 µm
            'expanded_uncertainty_display' => number_format(round($U, 2), 2),
        ];
    }

    /**
     * Calculate Point Readings and Deviations
     */
    public static function calculatePoints(array $points): array
    {
        $processed = [];
        $maxDevExt = 0.0;
        $maxDevInt = 0.0;

        foreach ($points as $idx => $pt) {
            $std = isset($pt['std']) && is_numeric($pt['std']) ? (float)$pt['std'] : 0.0;

            // Ext Jaw
            $r1_e = isset($pt['r1_ext']) && is_numeric($pt['r1_ext']) ? (float)$pt['r1_ext'] : null;
            $r2_e = isset($pt['r2_ext']) && is_numeric($pt['r2_ext']) ? (float)$pt['r2_ext'] : null;
            $r3_e = isset($pt['r3_ext']) && is_numeric($pt['r3_ext']) ? (float)$pt['r3_ext'] : null;

            $extVals = array_filter([$r1_e, $r2_e, $r3_e], function($v) { return $v !== null; });
            $meanExt = count($extVals) > 0 ? array_sum($extVals) / count($extVals) : null;
            $errExt = $meanExt !== null ? ($meanExt - $std) : null;

            // Int Jaw
            $r1_i = isset($pt['r1_int']) && is_numeric($pt['r1_int']) ? (float)$pt['r1_int'] : null;
            $r2_i = isset($pt['r2_int']) && is_numeric($pt['r2_int']) ? (float)$pt['r2_int'] : null;
            $r3_i = isset($pt['r3_int']) && is_numeric($pt['r3_int']) ? (float)$pt['r3_int'] : null;

            $intVals = array_filter([$r1_i, $r2_i, $r3_i], function($v) { return $v !== null; });
            $meanInt = count($intVals) > 0 ? array_sum($intVals) / count($intVals) : null;
            $errInt = $meanInt !== null ? ($meanInt - $std) : null;

            if ($errExt !== null && abs($errExt) > $maxDevExt) {
                $maxDevExt = abs($errExt);
            }
            if ($errInt !== null && abs($errInt) > $maxDevInt) {
                $maxDevInt = abs($errInt);
            }

            $processed[] = [
                'nominal'  => $pt['nominal'] ?? 0.0,
                'std'      => $std,
                'r1_ext'   => $r1_e,
                'r2_ext'   => $r2_e,
                'r3_ext'   => $r3_e,
                'mean_ext' => $meanExt !== null ? round($meanExt, 4) : null,
                'error_ext'=> $errExt !== null ? round($errExt, 5) : null,
                'r1_int'   => $r1_i,
                'r2_int'   => $r2_i,
                'r3_int'   => $r3_i,
                'mean_int' => $meanInt !== null ? round($meanInt, 4) : null,
                'error_int'=> $errInt !== null ? round($errInt, 5) : null,
            ];
        }

        return [
            'points' => $processed,
            'max_deviation_ext' => round($maxDevExt, 5),
            'max_deviation_int' => round($maxDevInt, 5),
        ];
    }
}
