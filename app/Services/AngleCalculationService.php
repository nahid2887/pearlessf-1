<?php

namespace App\Services;

class AngleCalculationService
{
    /**
     * Default test points from the Excel REPORT tab
     */
    public static function getDefaultTestRanges(): array
    {
        return [
            ['point_number' => 1, 'nominal' => 0.0,  'uuc_r1' => 0.0,  'uuc_r2' => 0.0,  'uuc_r3' => 0.0],
            ['point_number' => 2, 'nominal' => 3.0,  'uuc_r1' => 3.0,  'uuc_r2' => 3.0,  'uuc_r3' => 3.0],
            ['point_number' => 3, 'nominal' => 5.0,  'uuc_r1' => 5.0,  'uuc_r2' => 5.0,  'uuc_r3' => 5.0],
            ['point_number' => 4, 'nominal' => 9.0,  'uuc_r1' => 9.0,  'uuc_r2' => 9.0,  'uuc_r3' => 9.0],
            ['point_number' => 5, 'nominal' => 90.0, 'uuc_r1' => 90.0, 'uuc_r2' => 89.9, 'uuc_r3' => 90.0],
        ];
    }

    /**
     * Calculate statistical average, error, and measurement uncertainty for an Angle test point
     * as defined in the UNC tab of the specification spreadsheet.
     *
     * @param float $nominal Nominal / Standard angle setting in degrees (°)
     * @param array $uucReadings Array of 3 UUC readings in degrees (°)
     * @param float $masterUnc Master Standard Uncertainty in arcminutes (default: 1.6 min from PCSL_DM_06)
     * @param float $masterAcc Master Standard Accuracy in arcminutes (default: 1.0 min)
     * @param float $uucResolution UUC Resolution estimate in arcminutes (default: 1.25 min / 0.01° = 0.6 min)
     * @return array
     */
    public static function calculatePointUncertainty(
        float $nominal,
        array $uucReadings,
        float $masterUnc = 1.6000,
        float $masterAcc = 1.0000,
        float $uucResolution = 1.2500
    ): array {
        // 1. Filter numeric values
        $validUuc = array_values(array_filter($uucReadings, function ($v) {
            return is_numeric($v);
        }));

        $nUuc = count($validUuc);

        if ($nUuc === 0) {
            return [
                'nominal' => $nominal,
                'uuc_r1' => 0.0,
                'uuc_r2' => 0.0,
                'uuc_r3' => 0.0,
                'uuc_avg' => 0.0,
                'error' => 0.0,
                'std_dev' => 0.0,
                'type_a' => 0.0,
                'u1' => 0.0,
                'u2' => 0.0,
                'u3' => 0.0,
                'uc' => 0.0,
                'veff' => 0,
                'coverage_factor' => 2.0,
                'expanded_unc_min' => 0.0,
                'expanded_unc_deg' => 0.0,
            ];
        }

        // 2. Average of UUC readings (Xi)
        $uucAvg = array_sum($validUuc) / $nUuc;
        $error = $uucAvg - $nominal;

        // 3. Type A Evaluation (Repeatability)
        $sampleStdDev = 0.0;
        $typeA = 0.0;

        if ($nUuc >= 2) {
            $sumSqDiff = 0.0;
            foreach ($validUuc as $val) {
                $sumSqDiff += pow((float)$val - $uucAvg, 2);
            }
            $sampleStdDev = sqrt($sumSqDiff / ($nUuc - 1));
            // Standard deviation of the mean sm = s / sqrt(n)
            $typeA = $sampleStdDev / sqrt($nUuc);
        }

        // 4. Type B Evaluation (in arcminutes):
        // U1: Uncertainty of Masters (Normal distribution, divisor 2)
        $u1 = $masterUnc / 2.0;

        // U2: Accuracy of Masters (Rectangular distribution, divisor sqrt(3))
        $u2 = $masterAcc / sqrt(3.0);

        // U3: Resolution of UUC (Rectangular distribution, divisor sqrt(3))
        $u3 = $uucResolution / sqrt(3.0);

        // UA: Standard (Type A) uncertainty
        $uA = $typeA;

        // 5. Combined Uncertainty (Uc) = sqrt(U1^2 + U2^2 + U3^2 + UA^2)
        $ucSquared = pow($u1, 2) + pow($u2, 2) + pow($u3, 2) + pow($uA, 2);
        $uc = sqrt($ucSquared);

        // 6. Effective Degrees of Freedom (Veff) via Welch-Satterthwaite equation:
        // Veff = uc^4 / (uA^4 / (n - 1))
        $veff = 999999.0;
        if ($uA > 0.00001 && $nUuc > 1) {
            $denom = pow($uA, 4) / ($nUuc - 1);
            if ($denom > 0) {
                $veff = pow($uc, 4) / $denom;
            }
        }

        // 7. Coverage factor k = 2.00 (95.45% Confidence Level)
        $coverageFactor = 2.00;

        // 8. Expanded Uncertainty (U) = Uc * k (in min)
        $expandedUncMin = $uc * $coverageFactor;
        // Also formatted to 1 decimal place rounded as per UNC tab (e.g., 2.4 min)
        $expandedUncMinRounded = round($expandedUncMin, 1);
        $expandedUncDeg = $expandedUncMin / 60.0;

        return [
            'nominal' => $nominal,
            'uuc_r1' => isset($validUuc[0]) ? (float)$validUuc[0] : 0.0,
            'uuc_r2' => isset($validUuc[1]) ? (float)$validUuc[1] : 0.0,
            'uuc_r3' => isset($validUuc[2]) ? (float)$validUuc[2] : 0.0,
            'uuc_avg' => round($uucAvg, 4),
            'error' => round($error, 4),
            'std_dev' => round($sampleStdDev, 4),
            'type_a' => round($typeA, 4),
            'u1' => round($u1, 4),
            'u2' => round($u2, 4),
            'u3' => round($u3, 4),
            'uc' => round($uc, 4),
            'veff' => round($veff, 2),
            'coverage_factor' => $coverageFactor,
            'expanded_unc_min' => round($expandedUncMin, 3),
            'expanded_unc_min_display' => number_format($expandedUncMinRounded, 1, '.', ''),
            'expanded_unc_deg' => round($expandedUncDeg, 4),
        ];
    }

    /**
     * Process array of test points
     */
    public static function processPoints(
        array $points,
        float $masterUnc = 1.6,
        float $masterAcc = 1.0,
        float $uucResolution = 1.25
    ): array {
        $processed = [];
        $maxUncertaintyMin = 0.0;

        foreach ($points as $idx => $p) {
            $nominal = (float)($p['nominal'] ?? $p['nominal_setting'] ?? 0.0);
            $r1 = isset($p['uuc_r1']) ? (float)$p['uuc_r1'] : $nominal;
            $r2 = isset($p['uuc_r2']) ? (float)$p['uuc_r2'] : $nominal;
            $r3 = isset($p['uuc_r3']) ? (float)$p['uuc_r3'] : $nominal;

            $pointUnc = isset($p['master_unc']) && $p['master_unc'] !== '' ? (float)$p['master_unc'] : $masterUnc;
            $pointAcc = isset($p['master_acc']) && $p['master_acc'] !== '' ? (float)$p['master_acc'] : $masterAcc;
            $pointRes = isset($p['uuc_res']) && $p['uuc_res'] !== '' ? (float)$p['uuc_res'] : $uucResolution;

            $calc = self::calculatePointUncertainty(
                $nominal,
                [$r1, $r2, $r3],
                $pointUnc,
                $pointAcc,
                $pointRes
            );

            $calc['point_number'] = $idx + 1;
            $processed[] = $calc;

            if ($calc['expanded_unc_min'] > $maxUncertaintyMin) {
                $maxUncertaintyMin = $calc['expanded_unc_min'];
            }
        }

        return [
            'points' => $processed,
            'max_expanded_uncertainty_min' => round($maxUncertaintyMin, 3),
            'max_expanded_uncertainty_min_display' => number_format(round($maxUncertaintyMin, 1), 1, '.', ''),
        ];
    }
}
