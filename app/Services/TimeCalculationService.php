<?php

namespace App\Services;

class TimeCalculationService
{
    /**
     * Parse time string into total seconds.
     * Supports formats:
     * - "HH:MM" -> e.g. "00:30" -> 1800 s
     * - "HH:MM:SS" -> e.g. "00:30:15" -> 1815 s
     * - "HH:MM:SS.sss" -> e.g. "00:30:00.475" -> 1800.475 s
     * - Numeric -> e.g. 1800.475 -> 1800.475 s
     */
    public static function parseTimeToSeconds($val): ?float
    {
        if ($val === null || $val === '') {
            return null;
        }

        if (is_numeric($val)) {
            return (float) $val;
        }

        $str = trim((string) $val);
        $parts = explode(':', $str);

        if (count($parts) === 2) {
            // HH:MM
            $h = (float) ($parts[0] ?? 0);
            $m = (float) ($parts[1] ?? 0);
            return ($h * 3600) + ($m * 60);
        } elseif (count($parts) === 3) {
            // HH:MM:SS or HH:MM:SS.sss
            $h = (float) ($parts[0] ?? 0);
            $m = (float) ($parts[1] ?? 0);
            $s = (float) ($parts[2] ?? 0);
            return ($h * 3600) + ($m * 60) + $s;
        } elseif (count($parts) === 4) {
            // HH:MM:SS:ms or similar
            $h = (float) ($parts[0] ?? 0);
            $m = (float) ($parts[1] ?? 0);
            $s = (float) ($parts[2] ?? 0);
            $ms = (float) ($parts[3] ?? 0);
            return ($h * 3600) + ($m * 60) + $s + ($ms / 1000);
        }

        return is_numeric($str) ? (float) $str : null;
    }

    /**
     * Format seconds back to HH:MM or HH:MM:SS.sss string format.
     */
    public static function formatSecondsToTime(float $sec, bool $includeMillis = true): string
    {
        $sign = $sec < 0 ? '-' : '';
        $sec = abs($sec);

        $h = floor($sec / 3600);
        $rem = $sec - ($h * 3600);
        $m = floor($rem / 60);
        $s = $rem - ($m * 60);

        if ($includeMillis) {
            $wholeSec = floor($s);
            $fraction = round(($s - $wholeSec) * 1000);
            return sprintf("%s%02d:%02d:%02d.%03d", $sign, $h, $m, $wholeSec, $fraction);
        } else {
            return sprintf("%s%02d:%02d", $sign, $h, $m);
        }
    }

    /**
     * Sample standard deviation: sqrt( sum((x - mean)^2) / (n - 1) )
     */
    public static function standardDeviation(array $arr): float
    {
        $num = count($arr);
        if ($num <= 1) {
            return 0.0;
        }

        $mean = array_sum($arr) / $num;
        $variance = 0.0;
        foreach ($arr as $x) {
            $variance += pow($x - $mean, 2);
        }

        return sqrt($variance / ($num - 1));
    }

    /**
     * Stepwise Standard Correction D(B) based on Observed Mean B (in seconds)
     */
    public static function getCorrection(float $B): float
    {
        if ($B < 2.0) {
            return -0.005;
        } elseif ($B < 61.0) {
            return -0.339;
        } elseif ($B < 3601.0) {
            return 0.289;
        } elseif ($B < 21601.0) {
            return -1.195;
        } elseif ($B < 36001.0) {
            return -2.699;
        } elseif ($B < 86405.0) {
            return -20.198;
        } else {
            return -20.198;
        }
    }

    /**
     * Student's t-distribution lookup table for Coverage Factor k at 95.45% Confidence Level
     */
    public static function getCoverageFactor(float $veff): float
    {
        $tTable = [
            1.0 => 13.97,
            2.0 => 4.53,
            3.0 => 3.31,
            4.0 => 2.87,
            5.0 => 2.65,
            6.0 => 2.52,
            7.0 => 2.43,
            8.0 => 2.37,
            9.0 => 2.32,
            10.0 => 2.28,
            11.0 => 2.25,
            12.0 => 2.23,
            13.0 => 2.21,
            14.0 => 2.20,
            15.0 => 2.18,
            16.0 => 2.17,
            17.0 => 2.16,
            18.0 => 2.15,
            19.0 => 2.14,
            20.0 => 2.13,
            25.0 => 2.11,
            30.0 => 2.09,
            35.0 => 2.07,
            40.0 => 2.06,
            45.0 => 2.06,
            50.0 => 2.05,
            100.0 => 2.025,
            101.0 => 2.00,
        ];

        if ($veff <= 1.0) {
            return 13.97;
        }

        $lastK = 13.97;
        foreach ($tTable as $vThreshold => $kVal) {
            if ($veff >= $vThreshold) {
                $lastK = $kVal;
            } else {
                break;
            }
        }

        return $lastK;
    }

    /**
     * Calculate uncertainty budget for a single calibration point.
     *
     * @param array $observedReadings Array of observed readings (in seconds or strings)
     * @param array $specifiedReadings Array of specified readings (in seconds or strings)
     * @param float $uucResolution Default 0.01 s
     * @param float $stdAccuracy Default 0.01 s
     * @return array Calculation breakdown matching Excel Time sheet
     */
    public static function calculatePointUncertainty(
        array $observedReadings,
        array $specifiedReadings,
        float $uucResolution = 0.01,
        float $stdAccuracy = 0.01
    ): array {
        // Filter out null/empty values and convert to seconds
        $obsSecs = [];
        foreach ($observedReadings as $r) {
            $parsed = self::parseTimeToSeconds($r);
            if ($parsed !== null) {
                $obsSecs[] = $parsed;
            }
        }

        $specSecs = [];
        foreach ($specifiedReadings as $r) {
            $parsed = self::parseTimeToSeconds($r);
            if ($parsed !== null) {
                $specSecs[] = $parsed;
            }
        }

        if (empty($obsSecs) && empty($specSecs)) {
            return [
                'has_data' => false,
                'observed_mean' => 0.0,
                'specified_mean' => 0.0,
                'uncertainty_delta' => 0.0,
                'correction' => 0.0,
                'true_value' => 0.0,
                'type_a_std' => 0.0,
                'type_a_uuc' => 0.0,
                'std_certificate' => 0.0,
                'std_drift' => 0.0,
                'uuc_resolution_unc' => 0.0,
                'human_reaction_unc' => 0.0,
                'std_accuracy_unc' => 0.0,
                'combined_uncertainty' => 0.0,
                'veff' => 0.0,
                'coverage_factor_k' => 2.0,
                'expanded_uncertainty' => 0.0,
                'error_of_uuc' => 0.0,
            ];
        }

        // B: Standard / Observed Mean
        $B = count($obsSecs) > 0 ? (array_sum($obsSecs) / count($obsSecs)) : 0.0;

        // F: UUC / Specified Mean
        $F = count($specSecs) > 0 ? (array_sum($specSecs) / count($specSecs)) : $B;

        // C: Uncertainty Delta (F - B)
        $C = $F - $B;

        // D: Error Correction
        $D = self::getCorrection($B);

        // E: True Value (B - D)
        $E = $B - $D;

        // G: Type A for Standard (stdev(obs) / sqrt(n))
        $stdevObs = self::standardDeviation($obsSecs);
        $G = count($obsSecs) > 0 ? ($stdevObs / sqrt(count($obsSecs))) : 0.0;

        // H: Type A for UUC (0.027 / sqrt(3))
        $H = 0.027 / sqrt(3.0);

        // I: Standard Certificate (C / 2)
        $I = $C / 2.0;

        // J: Standard Drift (C / sqrt(3))
        $J = $C / sqrt(3.0);

        // K: UUC Resolution (Resolution / (2 * sqrt(3)))
        $K = $uucResolution / (2.0 * sqrt(3.0));

        // L: Human Reaction Time Std (0.01 / sqrt(3))
        $L = 0.01 / sqrt(3.0);

        // M: Standard Accuracy (Accuracy / sqrt(3))
        $M = $stdAccuracy / sqrt(3.0);

        // N: Combined Uncertainty (sqrt( sumsq(G..M) ))
        $sumsq = pow($G, 2) + pow($H, 2) + pow($I, 2) + pow($J, 2) + pow($K, 2) + pow($L, 2) + pow($M, 2);
        $N = sqrt($sumsq);

        // O: veff = N^4 / ( (G^4 / 4) + (H^4 / 4) )
        $denom = (pow($G, 4) / 4.0) + (pow($H, 4) / 4.0);
        $O = $denom > 0 ? (pow($N, 4) / $denom) : 100.0;

        // P: Coverage Factor k
        $P = self::getCoverageFactor($O);

        // Q: Expanded Uncertainty (N * P)
        $Q = $N * $P;

        // R: Error of UUC (F - E)
        $R = $F - $E;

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
            'uuc_resolution_unc' => $K,
            'human_reaction_unc' => $L,
            'std_accuracy_unc' => $M,
            'combined_uncertainty' => $N,
            'veff' => $O,
            'coverage_factor_k' => $P,
            'expanded_uncertainty' => $Q,
            'error_of_uuc' => $R,
        ];
    }
}
