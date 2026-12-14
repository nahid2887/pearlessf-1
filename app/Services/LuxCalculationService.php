<?php

namespace App\Services;

class LuxCalculationService
{
    /**
     * Calculate statistical average, error, and measurement uncertainty for a LUX test point.
     *
     * @param array $uucReadings [R1, R2, R3] in lux
     * @param array $stdReadings [R1, R2, R3] in lux
     * @param float $stdUncPercent e.g. 6.0 %
     * @param float $resolution e.g. 0.01, 0.1, 1, 10, 100
     * @param float $chamberUniformity e.g. 0.5 %
     * @param float $chamberStability e.g. 0.2 %
     * @return array
     */
    public static function calculatePointUncertainty(
        array $uucReadings,
        array $stdReadings,
        float $stdUncPercent = 6.0,
        float $resolution = 0.1,
        float $chamberUniformity = 0.5,
        float $chamberStability = 0.2
    ): array {
        // 1. Filter numeric values
        $validUuc = array_values(array_filter($uucReadings, function ($v) {
            return is_numeric($v);
        }));
        $validStd = array_values(array_filter($stdReadings, function ($v) {
            return is_numeric($v);
        }));

        $nUuc = count($validUuc);
        $nStd = count($validStd);

        if ($nUuc === 0 && $nStd === 0) {
            return [
                'uuc_avg' => 0.0,
                'std_avg' => 0.0,
                'error' => 0.0,
                'type_a_lux' => 0.0,
                'type_a_percent' => 0.0,
                'u1' => 0.0,
                'u2' => 0.0,
                'u3' => 0.0,
                'u4' => 0.0,
                'uc_percent' => 0.0,
                'expanded_percent' => 0.0,
                'expanded_lux' => 0.0,
                'coverage_factor' => 2.0,
            ];
        }

        // Averages
        $uucAvg = $nUuc > 0 ? (array_sum($validUuc) / $nUuc) : 0.0;
        $stdAvg = $nStd > 0 ? (array_sum($validStd) / $nStd) : 0.0;
        $error = $uucAvg - $stdAvg;

        // 2. Type A Uncertainty for UUC readings
        $typeALux = 0.0;
        $typeAPercent = 0.0;

        if ($nUuc >= 2) {
            $sumSqDiff = 0.0;
            foreach ($validUuc as $val) {
                $sumSqDiff += pow((float)$val - $uucAvg, 2);
            }
            $sampleStdDev = sqrt($sumSqDiff / ($nUuc - 1));
            $typeALux = $sampleStdDev / sqrt($nUuc);
            if ($uucAvg > 0) {
                $typeAPercent = ($typeALux / $uucAvg) * 100.0;
            }
        }

        // 3. Type B Uncertainty Contributions (in %):
        // U1: Standard Used (Normal distribution, k=2 -> divisor 2)
        $u1 = $stdUncPercent / 2.0;

        // U2: Least Count / Resolution of UUC (Rectangular distribution, divisor sqrt(3))
        // Half resolution as % of reading
        $u2 = 0.0;
        if ($uucAvg > 0 && $resolution > 0) {
            $halfLc = ($resolution * 0.5);
            $halfLcPercent = ($halfLc / $uucAvg) * 100.0;
            $u2 = $halfLcPercent / sqrt(3);
        }

        // U3: Uniformity of Chamber (Rectangular distribution, divisor sqrt(3))
        $u3 = $chamberUniformity / sqrt(3);

        // U4: Stability of Chamber (Rectangular distribution, divisor sqrt(3))
        $u4 = $chamberStability / sqrt(3);

        // 4. Combined Uncertainty (uc) in %
        $ucSquared = pow($u1, 2) + pow($u2, 2) + pow($u3, 2) + pow($u4, 2) + pow($typeAPercent, 2);
        $ucPercent = sqrt($ucSquared);

        // 5. Expanded Uncertainty (U) with k=2 (95.45% confidence)
        $coverageFactor = 2.0;
        $expandedPercent = $ucPercent * $coverageFactor;
        $expandedLux = ($expandedPercent * $uucAvg) / 100.0;

        return [
            'uuc_avg' => round($uucAvg, 4),
            'std_avg' => round($stdAvg, 4),
            'error' => round($error, 4),
            'type_a_lux' => round($typeALux, 6),
            'type_a_percent' => round($typeAPercent, 6),
            'u1' => round($u1, 6),
            'u2' => round($u2, 6),
            'u3' => round($u3, 6),
            'u4' => round($u4, 6),
            'uc_percent' => round($ucPercent, 4),
            'expanded_percent' => round($expandedPercent, 3),
            'expanded_lux' => round($expandedLux, 4),
            'coverage_factor' => $coverageFactor,
        ];
    }

    /**
     * Get default standard test ranges for LUX meter calibration.
     */
    public static function getDefaultTestRanges(): array
    {
        return [
            [
                'range_label' => '0 to 20 lux (0.01 lux)',
                'resolution' => 0.01,
                'nominal' => 12.33,
                'uuc_r1' => 12.33, 'uuc_r2' => 12.33, 'uuc_r3' => 12.33,
                'std_r1' => 12.21, 'std_r2' => 12.21, 'std_r3' => 12.21,
            ],
            [
                'range_label' => '0 to 20 lux (0.01 lux)',
                'resolution' => 0.01,
                'nominal' => 18.10,
                'uuc_r1' => 18.10, 'uuc_r2' => 18.10, 'uuc_r3' => 18.11,
                'std_r1' => 18.02, 'std_r2' => 18.02, 'std_r3' => 18.02,
            ],
            [
                'range_label' => '20 to 200 lux (0.1 lux)',
                'resolution' => 0.1,
                'nominal' => 26.50,
                'uuc_r1' => 26.50, 'uuc_r2' => 26.40, 'uuc_r3' => 26.50,
                'std_r1' => 26.50, 'std_r2' => 26.50, 'std_r3' => 26.50,
            ],
            [
                'range_label' => '20 to 200 lux (0.1 lux)',
                'resolution' => 0.1,
                'nominal' => 100.0,
                'uuc_r1' => 99.10, 'uuc_r2' => 99.90, 'uuc_r3' => 99.20,
                'std_r1' => 101.10, 'std_r2' => 101.10, 'std_r3' => 101.10,
            ],
            [
                'range_label' => '20 to 200 lux (0.1 lux)',
                'resolution' => 0.1,
                'nominal' => 198.0,
                'uuc_r1' => 198.30, 'uuc_r2' => 198.30, 'uuc_r3' => 198.30,
                'std_r1' => 197.40, 'std_r2' => 197.50, 'std_r3' => 197.40,
            ],
            [
                'range_label' => '0 to 1999 lux (1 lux)',
                'resolution' => 1.0,
                'nominal' => 500.0,
                'uuc_r1' => 503.0, 'uuc_r2' => 503.0, 'uuc_r3' => 503.0,
                'std_r1' => 510.0, 'std_r2' => 510.0, 'std_r3' => 510.0,
            ],
            [
                'range_label' => '0 to 1999 lux (1 lux)',
                'resolution' => 1.0,
                'nominal' => 1000.0,
                'uuc_r1' => 1020.0, 'uuc_r2' => 1020.0, 'uuc_r3' => 1010.0,
                'std_r1' => 1025.0, 'std_r2' => 1025.0, 'std_r3' => 1025.0,
            ],
            [
                'range_label' => '0 to 1999 lux (1 lux)',
                'resolution' => 1.0,
                'nominal' => 1999.0,
                'uuc_r1' => 1991.0, 'uuc_r2' => 1991.0, 'uuc_r3' => 1991.0,
                'std_r1' => 1999.0, 'std_r2' => 1999.0, 'std_r3' => 1999.0,
            ],
            [
                'range_label' => '2000 to 20000 lux (10 lux)',
                'resolution' => 10.0,
                'nominal' => 2000.0,
                'uuc_r1' => 2020.0, 'uuc_r2' => 2020.0, 'uuc_r3' => 2020.0,
                'std_r1' => 2040.0, 'std_r2' => 2030.0, 'std_r3' => 2050.0,
            ],
            [
                'range_label' => '2000 to 20000 lux (10 lux)',
                'resolution' => 10.0,
                'nominal' => 5000.0,
                'uuc_r1' => 5040.0, 'uuc_r2' => 5040.0, 'uuc_r3' => 5040.0,
                'std_r1' => 5060.0, 'std_r2' => 5050.0, 'std_r3' => 5070.0,
            ],
            [
                'range_label' => '2000 to 20000 lux (10 lux)',
                'resolution' => 10.0,
                'nominal' => 10000.0,
                'uuc_r1' => 10010.0, 'uuc_r2' => 10010.0, 'uuc_r3' => 10010.0,
                'std_r1' => 10070.0, 'std_r2' => 10070.0, 'std_r3' => 10070.0,
            ],
            [
                'range_label' => '2000 to 20000 lux (10 lux)',
                'resolution' => 10.0,
                'nominal' => 15000.0,
                'uuc_r1' => 14900.0, 'uuc_r2' => 14900.0, 'uuc_r3' => 14900.0,
                'std_r1' => 14990.0, 'std_r2' => 14990.0, 'std_r3' => 14990.0,
            ],
        ];
    }
}
