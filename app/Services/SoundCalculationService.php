<?php

namespace App\Services;

class SoundCalculationService
{
    /**
     * Calculate statistical average, error, and measurement uncertainty for a Sound Level Meter test point.
     *
     * @param float $nominalSetting e.g. 94.0 or 114.0 dB
     * @param array $uucReadings [R1, R2, R3] in dB
     * @param float $masterUncertainty e.g. 0.26 dB (from Master Calibrator Certificate)
     * @param float $masterAccuracy e.g. 0.0 dB
     * @param float $uucLeastCount e.g. 0.1 dB
     * @return array
     */
    public static function calculatePointUncertainty(
        float $nominalSetting,
        array $uucReadings,
        float $masterUncertainty = 0.26,
        float $masterAccuracy = 0.0,
        float $uucLeastCount = 0.1
    ): array {
        // 1. Filter numeric values
        $validUuc = array_values(array_filter($uucReadings, function ($v) {
            return is_numeric($v);
        }));

        $nUuc = count($validUuc);

        if ($nUuc === 0) {
            return [
                'nominal' => $nominalSetting,
                'uuc_avg' => 0.0,
                'error' => 0.0,
                'std_dev' => 0.0,
                'type_a' => 0.0,
                'u1' => 0.0,
                'u2' => 0.0,
                'u3' => 0.0,
                'uc' => 0.0,
                'veff' => 0.0,
                'k' => 2.0,
                'expanded_uncertainty' => 0.0,
                'expanded_uncertainty_rounded' => 0.0,
                'remarks' => 'Pass',
            ];
        }

        // 2. Average & Error
        $uucAvg = array_sum($validUuc) / $nUuc;
        $error = $uucAvg - $nominalSetting;

        // 3. Type A Uncertainty
        $typeA = 0.0;
        $stdDev = 0.0;
        if ($nUuc >= 2) {
            $sumSqDiff = 0.0;
            foreach ($validUuc as $val) {
                $sumSqDiff += pow((float)$val - $uucAvg, 2);
            }
            $stdDev = sqrt($sumSqDiff / ($nUuc - 1));
            $typeA = $stdDev / sqrt($nUuc);
        }

        // 4. Type B Uncertainty Contributions (in dB):
        // U1: Uncertainty of Masters (Normal distribution, k=2 -> divisor 2)
        $u1 = $masterUncertainty > 0 ? ($masterUncertainty / 2.0) : 0.13;

        // U2: Accuracy/Error of Masters (Rectangular distribution, divisor sqrt(3))
        $u2 = $masterAccuracy > 0 ? ($masterAccuracy / sqrt(3.0)) : 0.0;

        // U3: Resolution of U.U.C (Rectangular distribution, divisor sqrt(3) on half least count)
        $halfLc = $uucLeastCount * 0.5;
        $u3 = $halfLc / sqrt(3.0);

        // 5. Combined Uncertainty (Uc) in dB
        $ucSquared = pow($u1, 2) + pow($u2, 2) + pow($u3, 2) + pow($typeA, 2);
        $uc = sqrt($ucSquared);

        // 6. Effective Degrees of Freedom (Veff) & Coverage Factor k
        $veff = 9999.0;
        if ($typeA > 0) {
            $veff = 4.0 * (pow($uc, 4) / pow($typeA, 4));
        }

        // Coverage factor k=2 (95.45% confidence level)
        $coverageFactor = 2.0;
        $expandedUncertainty = $uc * $coverageFactor;

        return [
            'nominal' => round($nominalSetting, 2),
            'uuc_avg' => round($uucAvg, 4),
            'error' => round($error, 4),
            'std_dev' => round($stdDev, 6),
            'type_a' => round($typeA, 6),
            'u1' => round($u1, 6),
            'u2' => round($u2, 6),
            'u3' => round($u3, 6),
            'uc' => round($uc, 6),
            'veff' => round($veff, 2),
            'k' => $coverageFactor,
            'expanded_uncertainty' => round($expandedUncertainty, 4),
            'expanded_uncertainty_rounded' => round($expandedUncertainty, 2),
            'remarks' => 'Pass',
        ];
    }

    /**
     * Get default standard test points for Sound Level Meter calibration (from reference Excel).
     */
    public static function getDefaultTestPoints(): array
    {
        return [
            [
                'point_number' => 1,
                'nominal_setting' => 94.0,
                'frequency' => '@ 1 kHz',
                'weighting' => "'A' Wtg.",
                'uuc_r1' => 94.2,
                'uuc_r2' => 94.1,
                'uuc_r3' => 94.2,
                'resolution' => 0.1,
                'remarks' => 'Pass',
            ],
            [
                'point_number' => 2,
                'nominal_setting' => 114.0,
                'frequency' => '@ 1 kHz',
                'weighting' => "'A' Wtg.",
                'uuc_r1' => 113.7,
                'uuc_r2' => 113.8,
                'uuc_r3' => 113.8,
                'resolution' => 0.1,
                'remarks' => 'Pass',
            ],
        ];
    }
}
