<?php

namespace App\Services;

use App\Models\VolumetricFlaskStandard;

class VolumetricFlaskCalculationService
{
    /**
     * Calculate Air Density (g/ml) using CIPM / OIML equation
     */
    public function calculateAirDensity(float $pressureMbar, float $humidityPercent, float $temperatureC): float
    {
        if ($temperatureC + 273.15 <= 0) {
            $temperatureC = 20.0;
        }

        // (((0.34848 * P) - (0.009 * RH) * EXP(0.061 * t)) / (273.15 + t)) / 1000
        $numerator = (0.34848 * $pressureMbar) - (0.009 * $humidityPercent * exp(0.061 * $temperatureC));
        $denominator = 273.15 + $temperatureC;

        return ($numerator / $denominator) / 1000.0;
    }

    /**
     * Calculate Water Density (g/ml) using Tanaka equation
     */
    public function calculateWaterDensity(float $waterTempC): float
    {
        // 0.99997495 * (1 - (((Tw - 3.983035)^2 * (Tw + 301.797)) / (522528.9 * (Tw + 69.34881))))
        $term1 = pow($waterTempC - 3.983035, 2) * ($waterTempC + 301.797);
        $term2 = 522528.9 * ($waterTempC + 69.34881);

        if ($term2 == 0) return 0.998186;

        return 0.99997495 * (1.0 - ($term1 / $term2));
    }

    /**
     * Calculate Z Factor (Conversion factor from mass in air to volume at reference temp 20°C)
     */
    public function calculateZFactor(
        float $waterDensity,
        float $airDensity,
        float $waterTempC,
        float $refTempC = 20.0,
        float $gamma = 0.000027,
        float $weightsDensity = 7.95
    ): float {
        $densityDiff = $waterDensity - $airDensity;
        if ($densityDiff == 0) return 1.00305;

        // (1 / (pW - pA)) * (1 - pA / pB) * (1 - gamma * (Tw - T0))
        $factor1 = 1.0 / $densityDiff;
        $factor2 = 1.0 - ($airDensity / $weightsDensity);
        $factor3 = 1.0 - ($gamma * ($waterTempC - $refTempC));

        return $factor1 * $factor2 * $factor3;
    }

    /**
     * Get Flask Neck Meniscus parameters (d in cm, h in mm)
     */
    public function getMeniscusParameters(float $nominalValue): array
    {
        if ($nominalValue <= 100.0) {
            return ['d' => 0.25, 'h' => 0.009];
        } elseif ($nominalValue <= 500.0) {
            return ['d' => 0.25, 'h' => 0.009];
        } elseif ($nominalValue <= 1000.0) {
            return ['d' => 0.25, 'h' => 0.009];
        } else {
            return ['d' => 0.50, 'h' => 0.015];
        }
    }

    /**
     * Get Master Standard Parameters based on selected standard name and Sr./ID No.
     */
    public function getStandardParameters(?string $stdName, ?string $srIdNo, float $nominalValue = 100.0): array
    {
        if (!empty($srIdNo)) {
            $record = VolumetricFlaskStandard::where('sr_id_no', $srIdNo)->first();
            if ($record) {
                $unc = (float)filter_var($record->uncertainty, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) ?: 0.001;
                $lin = (float)filter_var($record->linearity, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION) ?: 0.0001;
                return ['uncertainty' => $unc, 'linearity' => $lin];
            }
        }

        // Default scaling by volume
        if ($nominalValue <= 100.0) {
            return ['uncertainty' => 0.001, 'linearity' => 0.0001]; // D482641044/PCSL_MS-02
        } elseif ($nominalValue <= 1000.0) {
            return ['uncertainty' => 0.01, 'linearity' => 0.0];    // D446842331/PCSL_MS_03
        } else {
            return ['uncertainty' => 0.05, 'linearity' => 0.02];   // High capacity
        }
    }

    /**
     * Coverage factor k from Welch-Satterthwaite degrees of freedom
     */
    public function getStudentTCoverageFactor(float $veff): float
    {
        if ($veff >= 30.0 || is_infinite($veff) || is_nan($veff)) {
            return 2.00;
        }

        $tTable = [
            1 => 13.97, 2 => 4.53, 3 => 3.31, 4 => 2.87, 5 => 2.65, 6 => 2.52, 7 => 2.43,
            8 => 2.37, 9 => 2.32, 10 => 2.28, 11 => 2.25, 12 => 2.23, 13 => 2.21, 14 => 2.20,
            15 => 2.18, 16 => 2.17, 17 => 2.16, 18 => 2.15, 19 => 2.14, 20 => 2.13, 25 => 2.09, 30 => 2.00
        ];

        $roundedVeff = max(1, min(30, (int)round($veff)));
        return $tTable[$roundedVeff] ?? 2.00;
    }

    /**
     * Calculate Full Volumetric Flask BAB Uncertainty Budget
     */
    public function calculateBabUncertaintyBudget(
        float $nominalValue,
        array $massReadings,
        float $waterTemp = 20.1,
        float $airTemp = 20.05,
        float $pressure = 1010.0,
        float $humidity = 55.5,
        float $refTemp = 20.0,
        ?string $stdName = null,
        ?string $srIdNo = null,
        ?float $balanceUncertainty = null,
        ?float $balanceLinearity = null,
        float $thermoUncertainty = 0.23
    ): array {
        $stdParams = $this->getStandardParameters($stdName, $srIdNo, $nominalValue);
        $balUnc = $balanceUncertainty !== null && $balanceUncertainty > 0 ? $balanceUncertainty : $stdParams['uncertainty'];
        $balLin = $balanceLinearity !== null && $balanceLinearity >= 0 ? $balanceLinearity : $stdParams['linearity'];

        $validReadings = array_values(array_filter($massReadings, function($v) {
            return is_numeric($v) && $v > 0;
        }));

        $n = count($validReadings);
        $avgMass = $n > 0 ? (array_sum($validReadings) / $n) : $nominalValue;

        // Densities & Z Factor
        $airDensity = $this->calculateAirDensity($pressure, $humidity, $airTemp);
        $waterDensity = $this->calculateWaterDensity($waterTemp);
        $weightsDensity = 7.95;
        $gamma = 0.000027; // Borosilicate 3.3

        $A = 1.0 / ($waterDensity - $airDensity);
        $B = 1.0 - ($airDensity / $weightsDensity);
        $C = 1.0 - ($gamma * ($waterTemp - $refTemp));
        $Z = $A * $B * $C;

        $measuredVolume = $avgMass * $Z;
        $error = $nominalValue - $measuredVolume; // Error = Nominal Value - Measured Value

        // 1. Type A Repeatability (uA)
        $stdDev = 0.0;
        if ($n > 1) {
            $sumSq = 0.0;
            foreach ($validReadings as $m) {
                $sumSq += pow($m - $avgMass, 2);
            }
            $stdDev = sqrt($sumSq / ($n - 1));
        }
        $stdDevMean = $n > 0 ? ($stdDev / sqrt($n)) : 0.0;
        $uA = $stdDevMean * 1.0; // In Excel, uA is stdDevMean directly in ml
        $degFreedomA = max(1, $n - 1);

        // 2. U1: Master Balance Standard Uncertainty (Normal, k=2)
        $u1_std = $balUnc / 2.0;
        $c1 = $Z;
        $u1_contrib = abs($c1 * $u1_std);

        // 3. U2: Balance Linearity / Resolution (Rectangular, sqrt(3))
        $u2_std = $balLin > 0 ? ($balLin / sqrt(3.0)) : 0.0;
        $c2 = $Z;
        $u2_contrib = abs($c2 * $u2_std);

        // 4. U3: Water Temperature Measurement (Normal, k=2)
        $u3_std = $thermoUncertainty / 2.0;
        $c3 = $avgMass * $A * $B * (-$gamma);
        $u3_contrib = abs($c3 * $u3_std);

        // 5. U4: Water Density formula uncertainty (Tanaka, 9e-7, Rectangular)
        $u4_std = (9.0e-7) / sqrt(3.0);
        $c4 = -$avgMass * pow($A, 2) * $B * $C;
        $u4_contrib = abs($c4 * $u4_std);

        // 6. U5: Air Density variation (CIPM/OIML, Rectangular)
        $u5_std = (-3.84537e-08) / sqrt(3.0);
        $c5 = $avgMass * $A * $C * ($A * $B - (1.0 / $weightsDensity));
        $u5_contrib = abs($c5 * $u5_std);

        // 7. U6: Glass Cubic Expansion Coefficient uncertainty (Euramet cg-19, 5% of gamma, Rectangular)
        $u6_std = (0.05 * $gamma) / sqrt(3.0);
        $c6 = $avgMass * $A * $B * (-($waterTemp - $refTemp));
        $u6_contrib = abs($c6 * $u6_std);

        // 8. U7: Meniscus Setting & Reading uncertainty (PI * r^2 * h / 1000 / sqrt(3))
        $meniscusParams = $this->getMeniscusParameters($nominalValue);
        $d_cm = $meniscusParams['d'];
        $h_mm = $meniscusParams['h'];
        $vMeniscus = (M_PI * pow($d_cm / 2.0, 2) * $h_mm) / 1000.0;
        $u7_std = $vMeniscus / sqrt(3.0);
        $c7 = 1.0;
        $u7_contrib = abs($c7 * $u7_std);

        // Combined Standard Uncertainty (Uc)
        $sumSquares = pow($u1_contrib, 2)
                    + pow($u2_contrib, 2)
                    + pow($u3_contrib, 2)
                    + pow($u4_contrib, 2)
                    + pow($u5_contrib, 2)
                    + pow($u6_contrib, 2)
                    + pow($u7_contrib, 2)
                    + pow($uA, 2);

        $uc = sqrt($sumSquares);

        // Effective Degrees of Freedom (Veff - Welch-Satterthwaite)
        $veff = 100.0;
        if ($uA > 0.0 && $degFreedomA > 0) {
            $denominator = pow($uA, 4) / $degFreedomA;
            if ($denominator > 0) {
                $veff = pow($uc, 4) / $denominator;
            }
        }

        // Coverage Factor k @ 95.45% Confidence Level (Fixed k=2 per BAB workbook standard)
        $k = 2.00;

        // Expanded Uncertainty U (ml)
        $expandedUncertainty = $k * $uc;

        // Minimum CMC lookup floor per BAB scope
        $lookupFloor = $this->getUncertaintyForNominal($nominalValue);
        $reportedUncertainty = max($expandedUncertainty, $lookupFloor);

        return [
            'nominal_value'       => $nominalValue,
            'avg_mass'            => round($avgMass, 4),
            'measured_volume'     => round($measuredVolume, 4),
            'error'               => round($error, 4),
            'z_factor'            => $Z,
            'uA'                  => $uA,
            'u1_balance'          => $u1_contrib,
            'u2_linearity'        => $u2_contrib,
            'u3_water_temp'       => $u3_contrib,
            'u4_water_density'    => $u4_contrib,
            'u5_air_density'      => $u5_contrib,
            'u6_expansion'        => $u6_contrib,
            'u7_meniscus'         => $u7_contrib,
            'combined_uc'         => $uc,
            'veff'                => is_infinite($veff) || $veff > 100 ? '> 30 (∞)' : round($veff, 2),
            'k'                   => $k,
            'expanded_u_calc'     => round($expandedUncertainty, 4),
            'reported_u'          => round($reportedUncertainty, 3),
            'uncertainty'         => round($reportedUncertainty, 3),
            'confidence_level'    => '95.45 %',
        ];
    }

    /**
     * Calculate Standard Lookup Uncertainty (ml) based on nominal volume (CMC Floor from Workbooks)
     */
    public function getUncertaintyForNominal(float $nominalValue): float
    {
        if ($nominalValue <= 50.1) {
            return 0.0016; // 1.6 µl (from 50ml tab)
        } elseif ($nominalValue <= 100.1) {
            return 0.0016; // 1.6 µl (from 100ml tab)
        } elseif ($nominalValue <= 500.1) {
            return 0.0178; // 17.81 µl (from 500ml tab)
        } elseif ($nominalValue <= 1000.1) {
            return 0.0947; // 94.69 µl (from 1000ml tab)
        } else {
            return 0.6696; // 669.65 µl (from 5000ml tab)
        }
    }

    /**
     * Process multiple test points
     */
    public function processPoints(
        array $pointsData,
        float $airTemp = 20.2,
        float $humidity = 50.3,
        float $pressure = 1010.0,
        float $waterTemp = 20.1,
        float $refTemp = 20.0,
        ?string $stdName = null,
        ?string $srIdNo = null
    ): array {
        $processed = [];
        $maxUnc = 0.0;
        $zFactor = 1.00305;

        foreach ($pointsData as $idx => $pt) {
            $nom = (float)($pt['nominal_value'] ?? 100.0);
            $m1  = (float)($pt['m1'] ?? 0.0);
            $m2  = (float)($pt['m2'] ?? 0.0);
            $m3  = (float)($pt['m3'] ?? 0.0);

            $budget = $this->calculateBabUncertaintyBudget(
                $nom,
                [$m1, $m2, $m3],
                $waterTemp,
                $airTemp,
                $pressure,
                $humidity,
                $refTemp,
                $stdName,
                $srIdNo
            );

            $customUnc = isset($pt['uncertainty']) && is_numeric($pt['uncertainty']) && (float)$pt['uncertainty'] > 0
                ? (float)$pt['uncertainty']
                : $budget['reported_u'];

            $zFactor = $budget['z_factor'];
            if ($customUnc > $maxUnc) {
                $maxUnc = $customUnc;
            }

            $processed[] = [
                'point_number'    => $idx + 1,
                'reading_label'   => $pt['reading_label'] ?? ($nom . ' ml'),
                'nominal_value'   => $nom,
                'm1'              => $m1,
                'm2'              => $m2,
                'm3'              => $m3,
                'avg_mass'        => $budget['avg_mass'],
                'measured_volume' => $budget['measured_volume'],
                'error'           => $budget['error'],
                'uncertainty'     => $customUnc,
                'combined_uc'     => $budget['combined_uc'],
                'k'               => $budget['k'],
                'veff'            => $budget['veff'],
            ];
        }

        return [
            'points'          => $processed,
            'max_uncertainty' => $maxUnc,
            'z_factor'        => $zFactor,
        ];
    }
}
