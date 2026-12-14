<?php

namespace App\Services;

class GlasswareCalculationService
{
    /**
     * Calculate Air Density (g/ml) using CIPM / OIML equation
     *
     * @param float $pressureMbar Barometric pressure in mbar
     * @param float $humidityPercent Relative humidity in %
     * @param float $temperatureC Air temperature in °C
     * @return float Air density in g/ml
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
     *
     * @param float $waterTempC Water temperature in °C
     * @return float Water density in g/ml
     */
    public function calculateWaterDensity(float $waterTempC): float
    {
        // 0.99997495 * (1 - (((Tw - 3.983035)^2 * (Tw + 301.797)) / (522528.9 * (Tw + 69.34881))))
        $term1 = pow($waterTempC - 3.983035, 2) * ($waterTempC + 301.797);
        $term2 = 522528.9 * ($waterTempC + 69.34881);

        if ($term2 == 0) return 0.99820;

        return 0.99997495 * (1.0 - ($term1 / $term2));
    }

    /**
     * Calculate Z Factor (Conversion factor from mass to volume)
     *
     * @param float $waterDensity Density of water in g/ml
     * @param float $airDensity Density of air in g/ml
     * @param float $waterTempC Water temperature in °C
     * @param float $refTempC Reference calibration temperature in °C (default 20.0 or 27.0)
     * @param float $gamma Glass expansion coefficient (default 0.000027)
     * @param float $weightsDensity Balance weights density in g/cm3 (default 7.95 or 8.0)
     * @return float Z factor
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
        if ($densityDiff == 0) return 1.0039;

        // (1 / (pW - pA)) * (1 - pA / pB) * (1 - gamma * (Tw - T0))
        $factor1 = 1.0 / $densityDiff;
        $factor2 = 1.0 - ($airDensity / $weightsDensity);
        $factor3 = 1.0 - ($gamma * ($waterTempC - $refTempC));

        return $factor1 * $factor2 * $factor3;
    }

    /**
     * Meniscus diameter and height configuration according to volumetric capacity (1 ml to 5000 ml)
     * Derived from ISO 4787 / BAB standards:
     * - 1 ml: d=0.2 cm, h=0.005 mm
     * - 10 ml: d=0.8 cm, h=0.01 mm
     * - 25 ml: d=1.2 cm, h=0.02 mm
     * - 100 ml: d=2.5 cm, h=0.05 mm
     * - 250 ml: d=3.2 cm, h=0.08 mm
     * - 500 ml: d=4.5 cm, h=0.10 mm
     * - 1000 ml: d=6.0 cm, h=0.20 mm
     * - 5000 ml: d=11.0 cm, h=0.50 mm
     *
     * @param float $nominalValue
     * @return array [d => internal_diameter_cm, h => graduation_height_mm]
     */
    public function getMeniscusParameters(float $nominalValue): array
    {
        if ($nominalValue <= 1.5) {
            return ['d' => 0.2, 'h' => 0.005];
        } elseif ($nominalValue <= 12.0) {
            return ['d' => 0.8, 'h' => 0.01];
        } elseif ($nominalValue <= 35.0) {
            return ['d' => 1.2, 'h' => 0.02];
        } elseif ($nominalValue <= 120.0) {
            return ['d' => 2.5, 'h' => 0.05];
        } elseif ($nominalValue <= 250.0) {
            return ['d' => 3.2, 'h' => 0.08];
        } elseif ($nominalValue <= 600.0) {
            return ['d' => 4.5, 'h' => 0.10];
        } elseif ($nominalValue <= 1500.0) {
            return ['d' => 6.0, 'h' => 0.20];
        } else {
            return ['d' => 11.0, 'h' => 0.50];
        }
    }

    /**
     * Get Master Balance uncertainty and linearity based on nominal volume capacity
     *
     * @param float $nominalValue
     * @return array [uncertainty => grams, linearity => grams]
     */
    public function getBalanceParameters(float $nominalValue): array
    {
        if ($nominalValue <= 250.0) {
            // Analytical Balance (4 decimals)
            return ['uncertainty' => 0.0003, 'linearity' => 0.0001];
        } elseif ($nominalValue <= 1000.0) {
            // Precision Balance (2 decimals)
            return ['uncertainty' => 0.02, 'linearity' => 0.01];
        } else {
            // High-Capacity Balance (1-2 decimals for up to 5000ml)
            return ['uncertainty' => 0.05, 'linearity' => 0.02];
        }
    }

    /**
     * Get Student's t-distribution coverage factor for 95.45% Confidence Level
     *
     * @param float $veff Effective degrees of freedom
     * @return float Coverage factor k
     */
    public function getStudentTCoverageFactor(float $veff): float
    {
        if ($veff >= 30.0 || is_infinite($veff) || is_nan($veff)) {
            return 2.00;
        }

        $tTable = [
            1 => 13.97,
            2 => 4.53,
            3 => 3.31,
            4 => 2.87,
            5 => 2.65,
            6 => 2.52,
            7 => 2.43,
            8 => 2.37,
            9 => 2.32,
            10 => 2.28,
            11 => 2.25,
            12 => 2.23,
            13 => 2.21,
            14 => 2.20,
            15 => 2.18,
            16 => 2.17,
            17 => 2.16,
            18 => 2.15,
            19 => 2.14,
            20 => 2.13,
            25 => 2.09,
            30 => 2.00,
        ];

        $roundedVeff = max(1, min(30, (int)round($veff)));
        if (isset($tTable[$roundedVeff])) {
            return $tTable[$roundedVeff];
        }

        return 2.00;
    }

    /**
     * Calculate Full GUM / BAB (Bangladesh Accreditation Board) Uncertainty Budget
     * Logically scaled for all volumes from 1 ml up to 5000 ml
     *
     * @param float $nominalValue Nominal volume in ml
     * @param array $massReadings Mass readings in grams [M1, M2, M3]
     * @param float $waterTemp Water temp °C
     * @param float $airTemp Air temp °C
     * @param float $pressure Barometric pressure in mbar
     * @param float $humidity Relative humidity in %
     * @param float $refTemp Reference temperature °C (default 20.0)
     * @param float|null $balanceUncertainty Standard uncertainty of master balance in grams
     * @param float|null $balanceLinearity Linearity of master balance in grams
     * @param float $thermoUncertainty Thermometer uncertainty in °C (default 0.3)
     * @return array Full Uncertainty Budget Details
     */
    public function calculateBabUncertaintyBudget(
        float $nominalValue,
        array $massReadings,
        float $waterTemp = 20.1,
        float $airTemp = 20.2,
        float $pressure = 1010.0,
        float $humidity = 53.2,
        float $refTemp = 20.1,
        ?float $balanceUncertainty = null,
        ?float $balanceLinearity = null,
        float $thermoUncertainty = 0.3
    ): array {
        // Auto-scale balance precision per nominal capacity if not overridden
        $balParams = $this->getBalanceParameters($nominalValue);
        $balUnc = $balanceUncertainty !== null && $balanceUncertainty > 0 ? $balanceUncertainty : $balParams['uncertainty'];
        $balLin = $balanceLinearity !== null && $balanceLinearity > 0 ? $balanceLinearity : $balParams['linearity'];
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
        $error = $measuredVolume - $nominalValue;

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
        $uA = $stdDevMean * $Z;
        $degFreedomA = max(1, $n - 1);

        // 2. U1: Master Balance Standard Uncertainty (Normal, k=2)
        $u1_std = $balUnc / 2.0;
        $c1 = $Z;
        $u1_contrib = abs($c1 * $u1_std);

        // 3. U2: Balance Linearity / Resolution (Rectangular, sqrt(3))
        $u2_std = $balLin / sqrt(3.0);
        $c2 = $Z;
        $u2_contrib = abs($c2 * $u2_std);

        // 4. U3: Water Temperature Measurement (Normal, k=2)
        $u3_std = $thermoUncertainty / 2.0;
        $c3 = $avgMass * $A * $B * (-$gamma);
        $u3_contrib = abs($c3 * $u3_std);

        // 5. U4: Water Density formula uncertainty (9e-7, Rectangular)
        $u4_std = (9.0e-7) / sqrt(3.0);
        $c4 = -$avgMass * pow($A, 2) * $B * $C;
        $u4_contrib = abs($c4 * $u4_std);

        // 6. U5: Air Density variation (1e-5, Rectangular)
        $u5_std = (1.0e-5) / sqrt(3.0);
        $c5 = $avgMass * $A * $C * ($A * $B - (1.0 / $weightsDensity));
        $u5_contrib = abs($c5 * $u5_std);

        // 7. U6: Glass Cubic Expansion Coefficient uncertainty (5% of gamma, Rectangular)
        $u6_std = (0.05 * $gamma) / sqrt(3.0);
        $c6 = $avgMass * $A * $B * (-($waterTemp - $refTemp));
        $u6_contrib = abs($c6 * $u6_std);

        // 8. U7: Meniscus Setting & Reading uncertainty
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

        // Coverage Factor k @ 95.45% Confidence Level
        $k = $this->getStudentTCoverageFactor($veff);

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
     * Calculate Standard Lookup Uncertainty (ml) based on nominal volume (CMC Floor)
     *
     * @param float $nominalValue Nominal capacity in ml
     * @return float Expanded uncertainty (± ml)
     */
    public function getUncertaintyForNominal(float $nominalValue): float
    {
        if ($nominalValue <= 5.1) {
            return 0.001;
        } elseif ($nominalValue <= 10.1) {
            return 0.005;
        } elseif ($nominalValue <= 50.1) {
            return 0.007;
        } elseif ($nominalValue <= 100.1) {
            return 0.008;
        } elseif ($nominalValue <= 500.1) {
            return 0.3;
        } elseif ($nominalValue <= 1000.1) {
            return 0.6;
        } else {
            return 0.8;
        }
    }

    /**
     * Process a single test point row with full BAB Uncertainty integration
     *
     * @param float $nominalValue Nominal volume (ml)
     * @param float $m1 Mass reading 1 (g)
     * @param float $m2 Mass reading 2 (g)
     * @param float $m3 Mass reading 3 (g)
     * @param float $zFactor Calculated Z factor
     * @param float|null $customUncertainty Optional custom uncertainty override
     * @param float $waterTemp Water temperature
     * @param float $airTemp Air temperature
     * @param float $pressure Barometric pressure
     * @param float $humidity Relative humidity
     * @param float $refTemp Reference temperature
     * @return array
     */
    public function processSinglePoint(
        float $nominalValue,
        float $m1,
        float $m2,
        float $m3,
        float $zFactor,
        ?float $customUncertainty = null,
        float $waterTemp = 20.1,
        float $airTemp = 20.2,
        float $pressure = 1010.0,
        float $humidity = 53.2,
        float $refTemp = 20.1
    ): array {
        $budget = $this->calculateBabUncertaintyBudget(
            $nominalValue,
            [$m1, $m2, $m3],
            $waterTemp,
            $airTemp,
            $pressure,
            $humidity,
            $refTemp
        );

        $uncertainty = $customUncertainty !== null && $customUncertainty > 0
            ? $customUncertainty
            : $budget['reported_u'];

        return [
            'nominal_value'   => $nominalValue,
            'm1'              => $m1,
            'm2'              => $m2,
            'm3'              => $m3,
            'avg_mass'        => $budget['avg_mass'],
            'measured_volume' => $budget['measured_volume'],
            'error'           => $budget['error'],
            'uncertainty'     => $uncertainty,
            'combined_uc'     => $budget['combined_uc'],
            'veff'            => $budget['veff'],
            'k'               => $budget['k'],
            'remarks'         => (abs($budget['error']) <= $uncertainty * 2.5) ? 'Pass' : 'Check',
        ];
    }

    /**
     * Process array of test point rows
     *
     * @param array $points Raw point entries
     * @param float $airTemp Air temperature in °C
     * @param float $humidity Humidity in %
     * @param float $pressure Barometric pressure in mbar
     * @param float $waterTemp Water temperature in °C
     * @param float $refTemp Reference temperature (default 20.0 or 27.0)
     * @return array Processed test points and summary
     */
    public function processPoints(
        array $points,
        float $airTemp = 20.2,
        float $humidity = 53.2,
        float $pressure = 1010.0,
        float $waterTemp = 20.1,
        float $refTemp = 20.1
    ): array {
        $airDensity = $this->calculateAirDensity($pressure, $humidity, $airTemp);
        $waterDensity = $this->calculateWaterDensity($waterTemp);
        $zFactor = $this->calculateZFactor($waterDensity, $airDensity, $waterTemp, $refTemp);

        $processed = [];
        $maxUnc = 0.005;

        foreach ($points as $idx => $pt) {
            $nom = (float)($pt['nominal_value'] ?? 10.0);
            $m1 = (float)($pt['m1'] ?? 0.0);
            $m2 = (float)($pt['m2'] ?? 0.0);
            $m3 = (float)($pt['m3'] ?? 0.0);
            $customUnc = isset($pt['uncertainty']) && is_numeric($pt['uncertainty']) ? (float)$pt['uncertainty'] : null;

            $result = $this->processSinglePoint(
                $nom,
                $m1,
                $m2,
                $m3,
                $zFactor,
                $customUnc,
                $waterTemp,
                $airTemp,
                $pressure,
                $humidity,
                $refTemp
            );

            $result['point_number'] = $pt['point_number'] ?? ($idx + 1);
            $result['reading_label'] = $pt['reading_label'] ?? (($idx === 0 ? '10 %' : ($idx === 1 ? '50 %' : '100 %')) . ' of Nominal Value');

            if ($result['uncertainty'] > $maxUnc) {
                $maxUnc = $result['uncertainty'];
            }

            $processed[] = $result;
        }

        return [
            'points'          => $processed,
            'air_density'     => $airDensity,
            'water_density'   => $waterDensity,
            'z_factor'        => $zFactor,
            'max_uncertainty' => $maxUnc,
        ];
    }
}
