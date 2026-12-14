<?php

namespace App\Services;

class TachometerCalculationService
{
    /**
     * Student's t-distribution lookup table for 95.45% Confidence Level
     */
    protected static array $tTable = [
        1 => 12.71, 2 => 4.30, 3 => 3.18, 4 => 2.78, 5 => 2.57, 6 => 2.45, 7 => 2.36, 8 => 2.31, 9 => 2.26,
        10 => 2.23, 11 => 2.20, 12 => 2.18, 13 => 2.16, 14 => 2.14, 15 => 2.13, 16 => 2.12, 17 => 2.11,
        18 => 2.10, 19 => 2.09, 20 => 2.09, 21 => 2.06, 22 => 2.06, 23 => 2.06, 24 => 2.06, 25 => 2.06,
        26 => 2.04, 27 => 2.04, 28 => 2.04, 29 => 2.04, 30 => 2.04
    ];

    /**
     * Get reference parameters based on Average UUC (Avg UCC) and Nominal Speed:
     * If Avg UUC <= 10 -> follow RPM 10(NC)
     * If Avg UUC <= 100 -> follow RPM 100(NC)
     * If Avg UUC <= 500 -> follow 500rmp(NC)
     * If Avg UUC <= 1000 -> follow RPM 1000(NC)
     * If Avg UUC 4999 to <= 5000 (or up to 9999) -> follow RPM 5000(NC)
     * If Avg UUC >= 10000 -> follow RPM 10000(NC)
     */
    public static function getParametersForReadings(float $uucAvg, float $stdAvg = 0.0, float $nominal = 0.0): array
    {
        // Priority to UUC Average reading, falling back to nominal or stdAvg
        $val = $uucAvg > 0 ? $uucAvg : ($nominal > 0 ? $nominal : $stdAvg);
        $rounded = round($val);

        if ($val <= 10.0 || $rounded <= 10 || ($nominal > 0 && $nominal <= 10)) {
            return [
                'sheet' => 'RPM 10(NC)',
                'master_unc' => 0.52,
                'master_acc' => 0.05,
                'master_res' => 0.1,
                'uuc_lc' => 0.1,
            ];
        } elseif ($val <= 100.0 || $rounded <= 100 || ($nominal > 0 && $nominal <= 100)) {
            return [
                'sheet' => 'RPM 100(NC)',
                'master_unc' => 0.38,
                'master_acc' => 0.05,
                'master_res' => 0.1,
                'uuc_lc' => 0.1,
            ];
        } elseif ($val <= 500.0 || $rounded <= 500 || ($nominal > 0 && $nominal <= 500)) {
            return [
                'sheet' => '500rpm',
                'master_unc' => 1.20,
                'master_acc' => 0.05,
                'master_res' => 0.1,
                'uuc_lc' => 0.1,
            ];
        } elseif ($val <= 1000.0 || $rounded <= 1000 || ($nominal > 0 && $nominal <= 1000) || ($val <= 1005.0 && $nominal == 1000)) {
            return [
                'sheet' => 'RPM 1000(NC)',
                'master_unc' => 0.24,
                'master_acc' => 0.05,
                'master_res' => 0.1,
                'uuc_lc' => 1.0,
            ];
        } elseif ($val <= 9999.0 || ($nominal > 0 && $nominal <= 5000) || ($val >= 4999.0 && $val <= 9999.0)) {
            return [
                'sheet' => 'RPM 5000(NC)',
                'master_unc' => 3.00,
                'master_acc' => 1.00,
                'master_res' => 0.1,
                'uuc_lc' => 1.0,
            ];
        } else { // >= 10000 (RPM 10000(NC))
            return [
                'sheet' => 'RPM 10000(NC)',
                'master_unc' => 5.00,
                'master_acc' => 0.50,
                'master_res' => 0.1,
                'uuc_lc' => 1.0,
            ];
        }
    }

    /**
     * Calculate measurement uncertainty and point error for a single Tachometer test point.
     *
     * @param float $nominalSetting Nominal Speed setting (e.g. 10, 100, 500, 1000, 5000, 10000)
     * @param array $stdReadings Array of Master Standard readings [std_r1, std_r2, std_r3]
     * @param array $uucReadings Array of UUC readings [uuc_r1, uuc_r2, uuc_r3]
     * @param float|null $masterUncertainty Master Calibrator uncertainty (optional override)
     * @param float|null $masterAccuracy Master Calibrator accuracy (optional override)
     * @param float $masterResolution Master Calibrator least count / resolution (default: 0.1 rpm)
     * @param float|null $uucResolution UUC least count
     * @return array
     */
    public function calculatePointUncertainty(
        float $nominalSetting,
        array $stdReadings,
        array $uucReadings,
        ?float $masterUncertainty = null,
        ?float $masterAccuracy = null,
        float $masterResolution = 0.1,
        ?float $uucResolution = null
    ): array {
        // 1. Filter numeric standard readings
        $numStd = array_values(array_filter($stdReadings, function ($r) {
            return is_numeric($r);
        }));
        if (empty($numStd)) {
            $numStd = [$nominalSetting];
        }
        $rawStdAvg = array_sum($numStd) / count($numStd);

        // 2. Filter numeric UUC readings
        $numUuc = array_values(array_filter($uucReadings, function ($r) {
            return is_numeric($r);
        }));
        if (empty($numUuc)) {
            $numUuc = [$rawStdAvg];
        }
        $n = count($numUuc);
        $rawUucAvg = array_sum($numUuc) / $n;

        // If >= 1000 rpm (least count = 1 rpm), averages are full whole numbers (ceil: e.g. 1001.3 -> 1002)
        $isWhole = ($nominalSetting >= 1000 || $rawUucAvg >= 1000 || $rawStdAvg >= 1000);
        $stdAvg = $isWhole ? (float)ceil($rawStdAvg) : $rawStdAvg;
        $uucAvg = $isWhole ? (float)ceil($rawUucAvg) : $rawUucAvg;

        // 3. Error (UUC Avg - Standard Avg)
        $error = $uucAvg - $stdAvg;

        // 4. Determine reference parameters from Avg UUC and Avg Standard
        $params = self::getParametersForReadings($uucAvg, $stdAvg, $nominalSetting);

        // 5. Type A Standard Uncertainty (uA) from UUC readings
        // For RPM 5000(NC) and RPM 10(NC), Excel template uses 5 rows [r1, r2, r3, nominal, nominal]
        $typeAVals = $numUuc;
        if ($params['sheet'] === 'RPM 5000(NC)') {
            $nomVal = $nominalSetting > 0 ? $nominalSetting : 5000.0;
            $typeAVals = array_merge($numUuc, [$nomVal, $nomVal]);
        } elseif ($params['sheet'] === 'RPM 10(NC)') {
            $nomVal = $nominalSetting > 0 ? $nominalSetting : 10.0;
            $typeAVals = array_merge($numUuc, [$nomVal, $nomVal]);
        }

        $typeA = 0.0;
        $stdDev = 0.0;
        $nTypeA = count($typeAVals);
        if ($nTypeA >= 2) {
            $avgTypeA = array_sum($typeAVals) / $nTypeA;
            $sumSq = 0.0;
            foreach ($typeAVals as $val) {
                $sumSq += pow((float)$val - $avgTypeA, 2);
            }
            $stdDev = sqrt($sumSq / ($nTypeA - 1));
            $typeA = $stdDev / sqrt($nTypeA);
        }

        $mUnc = ($masterUncertainty !== null && $masterUncertainty > 0)
            ? $masterUncertainty
            : $params['master_unc'];

        $mAcc = ($masterAccuracy !== null && $masterAccuracy > 0)
            ? $masterAccuracy
            : $params['master_acc'];

        $effectiveUucLc = ($uucResolution !== null && $uucResolution > 0)
            ? $uucResolution
            : $params['uuc_lc'];

        // 6. Type B Components (ISO GUM / BAB methodology):
        // u1: Uncertainty of Standard master stated in report (Normal: / 2)
        $u1 = $mUnc / 2.0;

        // u2: Accuracy of Standard master stated in report (Rectangular: / sqrt(3))
        $u2 = $mAcc / sqrt(3.0);

        // u9: Resolution of Standard master @ 50% of LC (Rectangular: (LC / 2) / sqrt(3))
        $u9 = ($masterResolution / 2.0) / sqrt(3.0);

        // u3: Resolution of UUC @ 50% of LC (Rectangular: (LC * 0.5) / sqrt(3))
        $u3 = ($effectiveUucLc * 0.5) / sqrt(3.0);

        // 7. Combined Standard Uncertainty (uc)
        $uc = sqrt(pow($u1, 2) + pow($u2, 2) + pow($u9, 2) + pow($u3, 2) + pow($typeA, 2));

        // 8. Effective Degrees of Freedom (Welch-Satterthwaite)
        $nuA = 9.0; // Standard nominal DOF in BAB template
        $veff = 999999.0;
        if ($typeA > 0.000001) {
            $veff = pow($uc, 4) / (pow($typeA, 4) / $nuA);
        }

        // 9. Coverage Factor k = 2.0 (95.45% Confidence Level)
        $k = 2.0;

        // 10. Expanded Uncertainty U = uc * k
        $expanded = $uc * $k;

        return [
            'nominal_setting' => round($nominalSetting, 4),
            'standard_reading' => round($stdAvg, 4),
            'std_readings' => $numStd,
            'std_avg' => round($stdAvg, 4),
            'uuc_readings' => $numUuc,
            'uuc_avg' => round($uucAvg, 4),
            'error' => round($error, 4),
            'std_dev' => round($stdDev, 6),
            'type_a' => round($typeA, 6),
            'reference_sheet' => $params['sheet'],
            'u1_standard_unc' => round($u1, 6),
            'u2_standard_acc' => round($u2, 6),
            'u9_standard_res' => round($u9, 6),
            'u3_uuc_res' => round($u3, 6),
            'combined_uncertainty' => round($uc, 6),
            'effective_dof' => round($veff, 2),
            'coverage_factor' => $k,
            'expanded_uncertainty' => round($expanded, 2),
            'expanded_uncertainty_exact' => $expanded,
            'confidence_level' => 95.45,
            'unit' => 'rpm',
        ];
    }

    /**
     * Process full table of test points.
     */
    public function processPoints(array $points, ?float $masterUncertainty = null, ?float $masterAccuracy = null): array
    {
        $processed = [];
        $maxError = 0.0;
        $maxUncertainty = 0.53;

        foreach ($points as $idx => $p) {
            $nom = (float)($p['nominal_setting'] ?? 10.0);
            $mode = $p['mode'] ?? 'Non Contact';

            // Standard Readings (User inputs)
            $stdR1 = isset($p['std_r1']) && $p['std_r1'] !== '' ? (float)$p['std_r1'] : (isset($p['standard_reading']) && $p['standard_reading'] !== '' ? (float)$p['standard_reading'] : $nom);
            $stdR2 = isset($p['std_r2']) && $p['std_r2'] !== '' ? (float)$p['std_r2'] : $stdR1;
            $stdR3 = isset($p['std_r3']) && $p['std_r3'] !== '' ? (float)$p['std_r3'] : $stdR1;

            // UUC Readings (User inputs)
            $uucR1 = isset($p['uuc_r1']) && $p['uuc_r1'] !== '' ? (float)$p['uuc_r1'] : $stdR1;
            $uucR2 = isset($p['uuc_r2']) && $p['uuc_r2'] !== '' ? (float)$p['uuc_r2'] : $stdR1;
            $uucR3 = isset($p['uuc_r3']) && $p['uuc_r3'] !== '' ? (float)$p['uuc_r3'] : $stdR1;

            $calc = $this->calculatePointUncertainty(
                $nom,
                [$stdR1, $stdR2, $stdR3],
                [$uucR1, $uucR2, $uucR3],
                $p['master_unc'] ?? $masterUncertainty,
                $p['master_acc'] ?? $masterAccuracy,
                0.1,
                $p['uuc_lc'] ?? null
            );

            if (abs($calc['error']) > $maxError) {
                $maxError = abs($calc['error']);
            }
            if ($calc['expanded_uncertainty'] > $maxUncertainty) {
                $maxUncertainty = $calc['expanded_uncertainty'];
            }

            $processed[] = [
                'point_number' => $idx + 1,
                'nominal_setting' => $nom,
                'mode' => $mode,
                'std_r1' => $stdR1,
                'std_r2' => $stdR2,
                'std_r3' => $stdR3,
                'standard_reading' => $calc['std_avg'],
                'std_avg' => $calc['std_avg'],
                'uuc_r1' => $uucR1,
                'uuc_r2' => $uucR2,
                'uuc_r3' => $uucR3,
                'uuc_avg' => $calc['uuc_avg'],
                'error' => $calc['error'],
                'uncertainty' => $calc['expanded_uncertainty'],
                'remarks' => $p['remarks'] ?? 'Pass',
                'details' => $calc,
            ];
        }

        return [
            'points' => $processed,
            'max_error' => round($maxError, 4),
            'max_uncertainty' => round($maxUncertainty, 2),
            'count' => count($processed),
        ];
    }
}
