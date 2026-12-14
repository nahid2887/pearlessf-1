<?php

namespace App\Services;

class PressureCalculationService
{
    const CONVERSIONS_TO_BAR = [
        'bar'    => 1.0,
        'kPa'    => 0.01,
        'Pa'     => 0.00001,
        'MPa'    => 10.0,
        'psi'    => 0.0689475729,
        'kg/cm²' => 0.980665,
        'kg/cm2' => 0.980665,
        'mbar'   => 0.001,
        'mmHg'   => 0.00133322387,
    ];

    public static function toBar(float $value, string $unit = 'bar'): float
    {
        $factor = self::CONVERSIONS_TO_BAR[$unit] ?? 1.0;
        return $value * $factor;
    }

    public static function fromBar(float $valueInBar, string $unit = 'bar'): float
    {
        $factor = self::CONVERSIONS_TO_BAR[$unit] ?? 1.0;
        return $valueInBar / $factor;
    }

    /**
     * Calculate point uncertainty strictly following Excel Pressure Tab formula
     */
    public static function calculatePointUncertainty(
        float $uuc,
        float $m1,
        float $m2,
        string $unit = 'bar',
        float $resolution = 0.001,
        ?float $stdExpandedUnc = null,
        float $zeroHysteresis = 0.0,
        float $repeatability = 0.0,
        float $k = 2.0
    ): array {
        // Convert all inputs to bar
        $uuc_b = self::toBar($uuc, $unit);
        $m1_b = self::toBar($m1, $unit);
        $m2_b = self::toBar($m2, $unit);
        $zeroHys_b = self::toBar($zeroHysteresis, $unit);
        $res_b = self::toBar($resolution, $unit);

        $mean_b = ($m1_b + $m2_b) / 2.0;
        $error_b = $uuc_b - $mean_b;
        $hysteresis_b = abs($m2_b - $m1_b);

        if ($uuc_b == 0.0 && $m1_b == 0.0 && $m2_b == 0.0) {
            return [
                'mean_value'           => 0.0,
                'error_value'          => 0.0,
                'hysteresis'           => 0.0,
                'std_expanded_unc'     => 0.0,
                'u_standard'           => 0.0,
                'u_resolution'         => 0.0,
                'u_zero_dev'           => 0.0,
                'u_hysteresis'         => 0.0,
                'u_repeatability'      => 0.0,
                'combined_uncertainty' => 0.0,
                'coverage_factor_k'    => $k,
                'expanded_uncertainty' => null, // Display as ---
                'expanded_unc_display' => '---',
            ];
        }

        // Standard expanded uncertainty in bar
        if ($stdExpandedUnc === null || $stdExpandedUnc <= 0) {
            $stdUnc_b = ($uuc_b <= 2.0) ? 0.0053 : 0.0051;
        } else {
            $stdUnc_b = self::toBar($stdExpandedUnc, $unit);
        }

        $u_standard = $stdUnc_b / 2.0;
        $u_resolution = $res_b / (2.0 * sqrt(3.0));
        $u_zero_dev = $zeroHys_b / (2.0 * sqrt(3.0));
        $u_hysteresis = $hysteresis_b / (2.0 * sqrt(3.0));
        $u_repeatability = self::toBar($repeatability, $unit);

        $uc_b = sqrt(
            pow($u_standard, 2) +
            pow($u_resolution, 2) +
            pow($u_zero_dev, 2) +
            pow($u_hysteresis, 2) +
            pow($u_repeatability, 2)
        );

        $U_b = $k * $uc_b;

        return [
            'mean_value'           => round(self::fromBar($mean_b, $unit), 6),
            'error_value'          => round(self::fromBar($error_b, $unit), 6),
            'hysteresis'           => round(self::fromBar($hysteresis_b, $unit), 6),
            'std_expanded_unc'     => round(self::fromBar($stdUnc_b, $unit), 6),
            'u_standard'           => round(self::fromBar($u_standard, $unit), 6),
            'u_resolution'         => round(self::fromBar($u_resolution, $unit), 6),
            'u_zero_dev'           => round(self::fromBar($u_zero_dev, $unit), 6),
            'u_hysteresis'         => round(self::fromBar($u_hysteresis, $unit), 6),
            'u_repeatability'      => round(self::fromBar($u_repeatability, $unit), 6),
            'combined_uncertainty' => round(self::fromBar($uc_b, $unit), 6),
            'coverage_factor_k'    => $k,
            'expanded_uncertainty' => round(self::fromBar($U_b, $unit), 6),
            'expanded_unc_display' => (string)round(self::fromBar($U_b, $unit), 4),
        ];
    }
}
