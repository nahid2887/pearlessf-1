<?php

namespace App\Services;

class TemperatureCalculationService
{
    public static function standardDeviation(array $arr): float
    {
        $num = count($arr);
        if ($num <= 1) return 0.0;
        $mean = array_sum($arr) / $num;
        $variance = 0.0;
        foreach ($arr as $x) {
            $variance += pow($x - $mean, 2);
        }
        return sqrt($variance / ($num - 1));
    }

    public static function getCoverageFactor(float $veff): float
    {
        $tTable = [
            1.0 => 13.97, 2.0 => 4.53, 3.0 => 3.31, 4.0 => 2.87, 5.0 => 2.65,
            6.0 => 2.52, 7.0 => 2.43, 8.0 => 2.37, 9.0 => 2.32, 10.0 => 2.28,
            11.0 => 2.25, 12.0 => 2.23, 13.0 => 2.21, 14.0 => 2.20, 15.0 => 2.18,
            20.0 => 2.13, 25.0 => 2.11, 30.0 => 2.09, 35.0 => 2.07, 40.0 => 2.06,
            50.0 => 2.05, 100.0 => 2.025, 101.0 => 2.00
        ];
        if ($veff <= 1.0) return 13.97;
        $lastK = 13.97;
        foreach ($tTable as $vThreshold => $kVal) {
            if ($veff >= $vThreshold) $lastK = $kVal;
            else break;
        }
        return $lastK;
    }

    public static function getCorrection(float $B): float
    {
        if ($B < 11.0) return 0.177;
        if ($B < 21.0) return 0.219;
        if ($B < 31.0) return 0.329;
        if ($B < 51.0) return 0.388;
        if ($B < 81.0) return 0.579;
        if ($B < 101.0) return 0.729;
        return 0.729;
    }

    public static function calculatePointUncertainty(
        array $observedReadings,
        array $specifiedReadings,
        float $uncertainty = 0.07,
        float $uucResolution = 0.1,
        float $stdResolution = 0.1
    ): array {
        $obs = array_values(array_filter($observedReadings, function($v) { return $v !== null && $v !== '' && is_numeric($v); }));
        $spec = array_values(array_filter($specifiedReadings, function($v) { return $v !== null && $v !== '' && is_numeric($v); }));

        if (empty($obs) && empty($spec)) {
            return [
                'has_data' => false,
                'observed_mean' => 0.0,
                'specified_mean' => 0.0,
                'uncertainty_delta' => $uncertainty,
                'correction' => 0.0,
                'true_value' => 0.0,
                'type_a_std' => 0.0,
                'type_a_uuc' => 0.0,
                'std_certificate' => 0.0,
                'std_drift' => 0.0,
                'uuc_resolution' => 0.0,
                'std_resolution' => 0.0,
                'chamber_homogeneity' => 0.0,
                'chamber_stability' => 0.0,
                'combined_uncertainty' => 0.0,
                'veff' => 0.0,
                'coverage_factor_k' => 2.0,
                'expanded_uncertainty' => 0.0,
                'error_of_uuc' => 0.0,
            ];
        }

        $B = count($obs) > 0 ? (array_sum($obs) / count($obs)) : 0.0;
        $C = $uncertainty;
        $D = self::getCorrection($B);
        $E = $B - $D;
        $F = count($spec) > 0 ? (array_sum($spec) / count($spec)) : $B;

        $G = count($obs) > 0 ? (self::standardDeviation($obs) / sqrt(count($obs))) : 0.0;
        $H = count($spec) > 0 ? (self::standardDeviation($spec) / sqrt(count($spec))) : 0.0;
        $I = $C / 2.0;
        $J = 0.25 * $C / sqrt(3.0); // Standard Drift
        $K = $uucResolution / (2.0 * sqrt(3.0));
        $L = $stdResolution / (2.0 * sqrt(3.0));
        $M = 0.1 / sqrt(3.0); // Chamber homogeneity
        $N = 0.1 / sqrt(3.0); // Chamber stability

        $sumsq = pow($G,2) + pow($H,2) + pow($I,2) + pow($J,2) + pow($K,2) + pow($L,2) + pow($M,2) + pow($N,2);
        $O = sqrt($sumsq);

        $denom = (pow($G,4) / 4.0) + (pow($H,4) / 4.0);
        $P = $denom > 0 ? (pow($O,4) / $denom) : 100.0;
        $Q = self::getCoverageFactor($P);
        $R = $O * $Q;
        $S = $F - $E;

        return [
            'has_data' => true,
            'observed_mean' => $B,
            'specified_mean' => $F,
            'uncertainty_delta' => $C,
            'correction' => $D,
            'true_value' => $E,
            'type_a_std' => $G,
            'type_a_uuc' => $H,
            'std_certificate' => $I,
            'std_drift' => $J,
            'uuc_resolution' => $K,
            'std_resolution' => $L,
            'chamber_homogeneity' => $M,
            'chamber_stability' => $N,
            'combined_uncertainty' => $O,
            'veff' => $P,
            'coverage_factor_k' => $Q,
            'expanded_uncertainty' => $R,
            'error_of_uuc' => $S,
        ];
    }
}
