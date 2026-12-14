<?php

namespace App\Services;

class DeadWeightCalculationService
{
    /**
     * Standard reference materials, densities (kg/m3), and uncertainties.
     * Source: NPL Training Material Table 6 / Excel Reading tab AA4:AC13
     */
    public static function getMaterialDensities(): array
    {
        return [
            'Stainless steel' => ['density' => 7950.0, 'uncertainty' => 140.0],
            'Platinum' => ['density' => 21400.0, 'uncertainty' => 150.0],
            'Nickel silver' => ['density' => 8600.0, 'uncertainty' => 170.0],
            'Brass' => ['density' => 8400.0, 'uncertainty' => 170.0],
            'Carbon steel' => ['density' => 7700.0, 'uncertainty' => 200.0],
            'Iron' => ['density' => 7800.0, 'uncertainty' => 200.0],
            'Cast iron(White)' => ['density' => 7700.0, 'uncertainty' => 400.0],
            'Cast iron(Grey)' => ['density' => 7100.0, 'uncertainty' => 600.0],
            'Aluminum' => ['density' => 2700.0, 'uncertainty' => 130.0],
        ];
    }

    /**
     * Calculate Moist Air Density (ρa) in g/cm3 and its uncertainty.
     * Formula from Excel Reading tab Row 14:
     * ρa = [ (0.348444 x P) - h(0.00252 x t - 0.020582) ] / (273.15 + t) / 1000
     * Reference ρ0 = 0.0012 g/cm3
     * u(ρa) = 10% of ρa
     */
    public static function calculateAirDensity(float $barometricPressureMbar, float $meanTempC, float $meanRh): array
    {
        $p = $barometricPressureMbar;
        $t = $meanTempC;
        $h = $meanRh;

        $denom = (273.15 + $t) * 1000.0;
        if ($denom <= 0) {
            $denom = 293.6 * 1000.0;
        }

        $num = (0.348444 * $p) - ($h * ((0.00252 * $t) - 0.020582));
        $rhoA = $num / $denom;

        // u(ρa) = 10% of ρa
        $uRhoA = 0.10 * $rhoA;
        $rho0 = 0.0012; // Reference air density g/cm3

        return [
            'rho_a' => $rhoA,
            'u_rho_a' => $uRhoA,
            'rho_0' => $rho0,
            'p' => $p,
            't' => $t,
            'h' => $h,
        ];
    }

    /**
     * Calculate A-B-B-A comparison difference for one run:
     * d = ((B1 - A1) + (B2 - A2)) / 2
     */
    public static function calculateAbbaDifference(float $a1, float $b1, float $b2, float $a2): float
    {
        return (($b1 - $a1) + ($b2 - $a2)) / 2.0;
    }

    /**
     * Calculate uncertainty and conventional mass for a single test point.
     */
    public static function calculatePointUncertainty(
        array $pointData,
        array $airDensityData,
        float $uucDensity = 7950.0,
        float $uucDensityUnc = 140.0,
        float $stdDensity = 7950.0,
        float $stdDensityUnc = 140.0
    ): array {
        $denom = (float)($pointData['denomination'] ?? 0.0);
        $mark = $pointData['mark'] ?? '';
        $denomLabel = $pointData['denom_label'] ?? ($denom < 1.0 ? round($denom * 1000) . ' mg' : ($denom + 0) . ' g');
        if ($mark) {
            $denomLabel .= ' ' . $mark;
        }

        $stdVal = (float)($pointData['std_value'] ?? $denom);
        $stdUnc = (float)($pointData['std_unc'] ?? 0.000001);
        $drift = (float)($pointData['drift'] ?? 0.000001);
        $lcBalance = (float)($pointData['lc_balance'] ?? 0.00001);
        $cmc = (float)($pointData['cmc'] ?? 0.000006);

        // Runs (A1, B1, B2, A2)
        $run1 = $pointData['run1'] ?? [$stdVal, $stdVal, $stdVal, $stdVal];
        $run2 = $pointData['run2'] ?? [$stdVal, $stdVal, $stdVal, $stdVal];
        $run3 = $pointData['run3'] ?? [$stdVal, $stdVal, $stdVal, $stdVal];

        $d1 = self::calculateAbbaDifference((float)$run1[0], (float)$run1[1], (float)$run1[2], (float)$run1[3]);
        $d2 = self::calculateAbbaDifference((float)$run2[0], (float)$run2[1], (float)$run2[2], (float)$run2[3]);
        $d3 = self::calculateAbbaDifference((float)$run3[0], (float)$run3[1], (float)$run3[2], (float)$run3[3]);

        $diffs = [$d1, $d2, $d3];
        $xMean = array_sum($diffs) / 3.0;

        // Sample standard deviation of differences
        $sumSqDiff = 0.0;
        foreach ($diffs as $d) {
            $sumSqDiff += pow($d - $xMean, 2);
        }
        $stdDev = sqrt($sumSqDiff / 2.0); // N - 1 = 2
        $uA = $stdDev / sqrt(3.0); // Standard Type A uncertainty

        // Air density values
        $rhoA = (float)($airDensityData['rho_a'] ?? 0.001193);
        $uRhoA = (float)($airDensityData['u_rho_a'] ?? 0.0001193);
        $rho0 = (float)($airDensityData['rho_0'] ?? 0.0012);

        // Volumes in m3:
        // Vt = (Denom / 1000) / UUC Density
        // Vr = (stdVal / 1000) / Std Density
        $vt = ($denom / 1000.0) / ($uucDensity > 0 ? $uucDensity : 7950.0);
        $vr = ($stdVal / 1000.0) / ($stdDensity > 0 ? $stdDensity : 7950.0);

        // Volume uncertainties:
        // u(Vt) = (uucDensityUnc / 2 / uucDensity) * Vt
        // u(Vr) = (stdDensityUnc / 2 / stdDensity) * Vr
        $uVt = ($uucDensityUnc / 2.0 / ($uucDensity > 0 ? $uucDensity : 7950.0)) * $vt;
        $uVr = ($stdDensityUnc / 2.0 / ($stdDensity > 0 ? $stdDensity : 7950.0)) * $vr;

        // Buoyancy correction uncertainty (Z):
        // Z = sqrt( (Vt - Vr)^2 * u(ρa)^2 + (ρa - ρ0)^2 * (u(Vt)^2 + u(Vr)^2) )
        $zSq = pow($vt - $vr, 2) * pow($uRhoA, 2) + pow($rhoA - $rho0, 2) * (pow($uVt, 2) + pow($uVr, 2));
        $z = sqrt(max(0, $zSq));
        $uBuoyancy = $z / sqrt(3.0);

        // Component uncertainties:
        $uStd = $stdUnc / 2.0;
        $uDrift = abs($drift) / sqrt(3.0);
        $uBalance = ($lcBalance / 2.0 * sqrt(2.0)) / sqrt(3.0);

        // Mass of test weight (Conventional Mass Mc):
        // Mc = stdVal + (ρa - ρ0) * (Vt - Vr) + xMean
        $mc = $stdVal + (($rhoA - $rho0) * ($vt - $vr)) + $xMean;

        // Combined standard uncertainty (uc):
        // uc = sqrt( uStd^2 + uDrift^2 + uBalance^2 + uBuoyancy^2 + uA^2 )
        $ucSq = pow($uStd, 2) + pow($uDrift, 2) + pow($uBalance, 2) + pow($uBuoyancy, 2) + pow($uA, 2);
        $uc = sqrt($ucSq);

        // Expanded uncertainty U (k = 2) compared with CMC:
        $expandedU = $uc * 2.0;
        $reportedUncertainty = max($cmc, $expandedU);

        // Error = Mc - Denom
        $error = $mc - $denom;

        // Decimal precision determined by balance least count
        $decimals = 5;
        if ($lcBalance > 0) {
            $lcStr = (string)$lcBalance;
            if (str_contains($lcStr, '.')) {
                $decimals = strlen(substr(strrchr($lcStr, "."), 1));
            } elseif ($lcBalance <= 0.00001) {
                $decimals = 5;
            }
        }
        if ($decimals < 5) {
            $decimals = 5;
        }

        return [
            'denomination' => $denom,
            'denom_label' => $denomLabel,
            'mark' => $mark,
            'std_value' => $stdVal,
            'std_unc' => $stdUnc,
            'drift' => $drift,
            'lc_balance' => $lcBalance,
            'cmc' => $cmc,
            'run1' => $run1,
            'run2' => $run2,
            'run3' => $run3,
            'd1' => $d1,
            'd2' => $d2,
            'd3' => $d3,
            'x_mean' => $xMean,
            'std_dev' => $stdDev,
            'u_a' => $uA,
            'vt' => $vt,
            'vr' => $vr,
            'u_vt' => $uVt,
            'u_vr' => $uVr,
            'u_buoyancy' => $uBuoyancy,
            'u_std' => $uStd,
            'u_drift' => $uDrift,
            'u_balance' => $uBalance,
            'mass_conventional' => $mc,
            'combined_unc' => $uc,
            'expanded_unc' => $expandedU,
            'reported_uncertainty' => $reportedUncertainty,
            'error' => $error,
            'decimals' => $decimals,
            'formatted_mass' => number_format($mc, $decimals, '.', ''),
            'formatted_error' => ($error > 0 ? '+' : '') . number_format($error, $decimals, '.', ''),
            'formatted_unc' => number_format($reportedUncertainty, $decimals, '.', ''),
        ];
    }

    /**
     * Default 23 test points from the Excel sheet (1mg to 200g weight set)
     * Matching Reading tab rows 20 to 86!
     */
    public static function getDefaultTestRanges(): array
    {
        return [
            [
                'no' => 1, 'mark' => '', 'denomination' => 0.001, 'denom_label' => '1 mg',
                'std_value' => 0.001001, 'std_unc' => 0.000001, 'drift' => 0.000001, 'lc_balance' => 0.00001, 'cmc' => 0.000006,
                'run1' => [0.00102, 0.00101, 0.00101, 0.00101],
                'run2' => [0.00101, 0.00101, 0.00102, 0.00102],
                'run3' => [0.00101, 0.00102, 0.00101, 0.00101],
            ],
            [
                'no' => 2, 'mark' => '', 'denomination' => 0.002, 'denom_label' => '2 mg',
                'std_value' => 0.001999, 'std_unc' => 0.000001, 'drift' => 0.000001, 'lc_balance' => 0.00001, 'cmc' => 0.000006,
                'run1' => [0.00201, 0.00203, 0.00204, 0.00201],
                'run2' => [0.00202, 0.00204, 0.00203, 0.00201],
                'run3' => [0.00201, 0.00203, 0.00203, 0.00201],
            ],
            [
                'no' => 3, 'mark' => '*', 'denomination' => 0.002, 'denom_label' => '2 mg*',
                'std_value' => 0.001999, 'std_unc' => 0.000001, 'drift' => 0.000001, 'lc_balance' => 0.00001, 'cmc' => 0.000006,
                'run1' => [0.00201, 0.00203, 0.00204, 0.00202],
                'run2' => [0.00201, 0.00203, 0.00203, 0.00201],
                'run3' => [0.00201, 0.00203, 0.00204, 0.00201],
            ],
            [
                'no' => 4, 'mark' => '', 'denomination' => 0.005, 'denom_label' => '5 mg',
                'std_value' => 0.004999, 'std_unc' => 0.000001, 'drift' => 0.000001, 'lc_balance' => 0.00001, 'cmc' => 0.000006,
                'run1' => [0.00503, 0.00504, 0.00504, 0.00502],
                'run2' => [0.00502, 0.00505, 0.00504, 0.00502],
                'run3' => [0.00502, 0.00504, 0.00504, 0.00503],
            ],
            [
                'no' => 5, 'mark' => '', 'denomination' => 0.010, 'denom_label' => '10 mg',
                'std_value' => 0.100002, 'std_unc' => 0.000001, 'drift' => 0.000001, 'lc_balance' => 0.00001, 'cmc' => 0.000008,
                'run1' => [0.01001, 0.01002, 0.01002, 0.01001],
                'run2' => [0.01002, 0.01002, 0.01002, 0.01001],
                'run3' => [0.01001, 0.01002, 0.01002, 0.01002],
            ],
            [
                'no' => 6, 'mark' => '', 'denomination' => 0.020, 'denom_label' => '20 mg',
                'std_value' => 0.020001, 'std_unc' => 0.000001, 'drift' => 0.000001, 'lc_balance' => 0.00001, 'cmc' => 0.000010,
                'run1' => [0.02001, 0.02009, 0.02009, 0.02001],
                'run2' => [0.02001, 0.02009, 0.02009, 0.02001],
                'run3' => [0.02001, 0.02009, 0.02009, 0.02001],
            ],
            [
                'no' => 7, 'mark' => '*', 'denomination' => 0.020, 'denom_label' => '20 mg*',
                'std_value' => 0.020001, 'std_unc' => 0.000001, 'drift' => 0.000001, 'lc_balance' => 0.00001, 'cmc' => 0.000010,
                'run1' => [0.02001, 0.2008, 0.2008, 0.02001],
                'run2' => [0.02001, 0.2008, 0.2008, 0.02001],
                'run3' => [0.02001, 0.2008, 0.2008, 0.02001],
            ],
            [
                'no' => 8, 'mark' => '', 'denomination' => 0.050, 'denom_label' => '50 mg',
                'std_value' => 0.050001, 'std_unc' => 0.000001, 'drift' => 0.000001, 'lc_balance' => 0.00001, 'cmc' => 0.000012,
                'run1' => [0.05002, 0.05011, 0.05011, 0.05003],
                'run2' => [0.05003, 0.05011, 0.05011, 0.05002],
                'run3' => [0.05002, 0.05011, 0.05011, 0.05002],
            ],
            [
                'no' => 9, 'mark' => '', 'denomination' => 0.100, 'denom_label' => '100 mg',
                'std_value' => 0.100001, 'std_unc' => 0.000001, 'drift' => 0.000001, 'lc_balance' => 0.00001, 'cmc' => 0.000016,
                'run1' => [0.10002, 0.10009, 0.10009, 0.10002],
                'run2' => [0.10002, 0.10009, 0.10009, 0.10002],
                'run3' => [0.10002, 0.10009, 0.10009, 0.10002],
            ],
            [
                'no' => 10, 'mark' => '', 'denomination' => 0.200, 'denom_label' => '200 mg',
                'std_value' => 0.200003, 'std_unc' => 0.000001, 'drift' => 0.000001, 'lc_balance' => 0.00001, 'cmc' => 0.000020,
                'run1' => [0.20003, 0.20009, 0.20009, 0.20003],
                'run2' => [0.20003, 0.20009, 0.20009, 0.20003],
                'run3' => [0.20003, 0.20009, 0.20009, 0.20003],
            ],
            [
                'no' => 11, 'mark' => '*', 'denomination' => 0.200, 'denom_label' => '200 mg*',
                'std_value' => 0.200003, 'std_unc' => 0.000001, 'drift' => 0.000001, 'lc_balance' => 0.00001, 'cmc' => 0.000020,
                'run1' => [0.20002, 0.2001, 0.2001, 0.20003],
                'run2' => [0.20002, 0.2001, 0.2001, 0.20003],
                'run3' => [0.20002, 0.2001, 0.2001, 0.20003],
            ],
            [
                'no' => 12, 'mark' => '', 'denomination' => 0.500, 'denom_label' => '500 mg',
                'std_value' => 0.500003, 'std_unc' => 0.000002, 'drift' => 0.000001, 'lc_balance' => 0.00001, 'cmc' => 0.000025,
                'run1' => [0.50002, 0.50011, 0.50011, 0.50003],
                'run2' => [0.50003, 0.50011, 0.50011, 0.50002],
                'run3' => [0.50002, 0.50011, 0.50011, 0.50002],
            ],
            [
                'no' => 13, 'mark' => '', 'denomination' => 1.0, 'denom_label' => '1 g',
                'std_value' => 1.000002, 'std_unc' => 0.000002, 'drift' => 0.000001, 'lc_balance' => 0.00001, 'cmc' => 0.000030,
                'run1' => [1.00002, 1.00012, 1.00012, 1.00002],
                'run2' => [1.00002, 1.00012, 1.00012, 1.00002],
                'run3' => [1.00002, 1.00012, 1.00012, 1.00002],
            ],
            [
                'no' => 14, 'mark' => '', 'denomination' => 2.0, 'denom_label' => '2 g',
                'std_value' => 2.000007, 'std_unc' => 0.000003, 'drift' => 0.000004, 'lc_balance' => 0.00001, 'cmc' => 0.000040,
                'run1' => [2.00002, 2.00012, 2.00012, 2.00002],
                'run2' => [2.00002, 2.00012, 2.00012, 2.00002],
                'run3' => [2.00002, 2.00012, 2.00012, 2.00002],
            ],
            [
                'no' => 15, 'mark' => '*', 'denomination' => 2.0, 'denom_label' => '2 g*',
                'std_value' => 2.000001, 'std_unc' => 0.000003, 'drift' => 0.000003, 'lc_balance' => 0.00001, 'cmc' => 0.000040,
                'run1' => [2.00002, 2.00012, 2.00012, 2.00002],
                'run2' => [2.00002, 2.00012, 2.00012, 2.00002],
                'run3' => [2.00002, 2.00012, 2.00012, 2.00002],
            ],
            [
                'no' => 16, 'mark' => '', 'denomination' => 5.0, 'denom_label' => '5 g',
                'std_value' => 5.000011, 'std_unc' => 0.000004, 'drift' => 0.000003, 'lc_balance' => 0.00001, 'cmc' => 0.000050,
                'run1' => [5.00002, 5.00013, 5.00013, 5.00002],
                'run2' => [5.00002, 5.00013, 5.00013, 5.00002],
                'run3' => [5.00002, 5.00013, 5.00013, 5.00002],
            ],
            [
                'no' => 17, 'mark' => '', 'denomination' => 10.0, 'denom_label' => '10 g',
                'std_value' => 10.000010, 'std_unc' => 0.000005, 'drift' => 0.000001, 'lc_balance' => 0.00001, 'cmc' => 0.000060,
                'run1' => [10.00002, 10.00014, 10.00014, 10.00002],
                'run2' => [10.00002, 10.00014, 10.00014, 10.00002],
                'run3' => [10.00002, 10.00014, 10.00014, 10.00002],
            ],
            [
                'no' => 18, 'mark' => '', 'denomination' => 20.0, 'denom_label' => '20 g',
                'std_value' => 19.999991, 'std_unc' => 0.000005, 'drift' => 0.000001, 'lc_balance' => 0.00001, 'cmc' => 0.000080,
                'run1' => [20.00002, 20.00015, 20.00015, 20.00002],
                'run2' => [20.00002, 20.00015, 20.00015, 20.00002],
                'run3' => [20.00002, 20.00015, 20.00015, 20.00002],
            ],
            [
                'no' => 19, 'mark' => '*', 'denomination' => 20.0, 'denom_label' => '20 g*',
                'std_value' => 19.999992, 'std_unc' => 0.000005, 'drift' => 0.000000, 'lc_balance' => 0.00001, 'cmc' => 0.000080,
                'run1' => [20.00002, 20.00016, 20.00016, 20.00002],
                'run2' => [20.00002, 20.00016, 20.00016, 20.00002],
                'run3' => [20.00002, 20.00016, 20.00016, 20.00002],
            ],
            [
                'no' => 20, 'mark' => '', 'denomination' => 50.0, 'denom_label' => '50 g',
                'std_value' => 50.000002, 'std_unc' => 0.000010, 'drift' => 0.000001, 'lc_balance' => 0.00001, 'cmc' => 0.000100,
                'run1' => [50.00002, 50.00018, 50.00018, 50.00002],
                'run2' => [50.00002, 50.00018, 50.00018, 50.00002],
                'run3' => [50.00002, 50.00018, 50.00018, 50.00002],
            ],
            [
                'no' => 21, 'mark' => '', 'denomination' => 100.0, 'denom_label' => '100 g',
                'std_value' => 100.000030, 'std_unc' => 0.000020, 'drift' => 0.000000, 'lc_balance' => 0.00001, 'cmc' => 0.000200,
                'run1' => [100.00014, 100.00081, 100.00081, 100.00014],
                'run2' => [100.00014, 100.00081, 100.00081, 100.00014],
                'run3' => [100.00014, 100.00081, 100.00081, 100.00014],
            ],
            [
                'no' => 22, 'mark' => '', 'denomination' => 200.0, 'denom_label' => '200 g',
                'std_value' => 200.000070, 'std_unc' => 0.000030, 'drift' => 0.000000, 'lc_balance' => 0.00010, 'cmc' => 0.000300,
                'run1' => [200.0002, 200.0005, 200.0005, 200.0002],
                'run2' => [200.0002, 200.0005, 200.0005, 200.0002],
                'run3' => [200.0002, 200.0005, 200.0005, 200.0002],
            ],
            [
                'no' => 23, 'mark' => '*', 'denomination' => 200.0, 'denom_label' => '200 g*',
                'std_value' => 200.000060, 'std_unc' => 0.000030, 'drift' => 0.000010, 'lc_balance' => 0.00010, 'cmc' => 0.000300,
                'run1' => [200.0004, 200.0002, 200.0003, 200.0002],
                'run2' => [200.0002, 200.0003, 200.0003, 200.0001],
                'run3' => [200.0002, 200.0001, 200.0001, 200.0004],
            ],
        ];
    }
}
