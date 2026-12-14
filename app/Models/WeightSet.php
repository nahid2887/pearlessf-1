<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeightSet extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'class', 'certification_number',
        'certification_date', 'valid_upto', 'traceability', 'sr_id_no', 'is_active'
    ];

    protected $casts = [
        'certification_date' => 'date',
        'valid_upto' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Get the balance standards (individual weights) belonging to this weight set.
     */
    public function balanceStandards()
    {
        return $this->hasMany(BalanceStandard::class, 'weight_set_id');
    }

    /**
     * Get all active balance standards with their nominal values.
     */
    public function getActiveBalanceStandards()
    {
        return $this->balanceStandards()
            ->where('is_active', true)
            ->orderBy('nominal_value')
            ->get();
    }

    /**
     * Get all nominal values from active balance standards.
     */
    public function getNominalValues()
    {
        return $this->balanceStandards()
            ->where('is_active', true)
            ->orderBy('nominal_value')
            ->pluck('nominal_value')
            ->toArray();
    }

    /**
     * Generate linearity points based on min/max range.
     */
    public function generateLinearityPoints($min, $max, $count = 9)
    {
        $points = [];

        // Get nominal values from balance standards
        $nominalValues = $this->getNominalValues();

        sort($nominalValues);

        if (empty($nominalValues)) {
            // Generate evenly distributed points
            return $this->generateEvenlyDistributedPoints($min, $max, $count);
        }

        // Find closest to min
        $minWeight = $this->findClosest($min, $nominalValues);

        // Find combination for max (if exact not available)
        $maxWeight = $this->findWeightCombination($max, $nominalValues);

        // Add min point
        $points[] = $minWeight;

        // Add intermediate points (weights between min and max)
        $intermediate = array_filter($nominalValues, function($v) use ($minWeight, $maxWeight) {
            return $v > $minWeight && $v < $maxWeight;
        });

        foreach ($intermediate as $val) {
            $points[] = $val;
        }

        // Add max point
        $points[] = $maxWeight;

        // Remove duplicates and sort
        $points = array_unique($points);
        sort($points);

        // If we have fewer points than needed, add calculated points
        if (count($points) < $count) {
            $needed = $count - count($points);
            $step = ($maxWeight - $minWeight) / ($needed + 1);

            for ($i = 1; $i <= $needed; $i++) {
                $midPoint = $minWeight + ($step * $i);
                $points[] = round($midPoint, 6);
            }

            $points = array_unique($points);
            sort($points);
        }

        // Limit to count and return
        return array_slice($points, 0, $count);
    }

    /**
     * Generate evenly distributed points when no weights are available.
     */
    private function generateEvenlyDistributedPoints($min, $max, $count)
    {
        $points = [];
        $step = ($max - $min) / ($count - 1);

        for ($i = 0; $i < $count; $i++) {
            $points[] = round($min + ($step * $i), 6);
        }

        return $points;
    }

    /**
     * Find closest weight from available weights.
     */
    private function findClosest($target, $values)
    {
        if (empty($values)) {
            return $target;
        }

        $closest = null;
        $minDiff = INF;

        foreach ($values as $value) {
            $diff = abs($value - $target);
            if ($diff < $minDiff) {
                $minDiff = $diff;
                $closest = $value;
            }
        }

        return $closest ?? $target;
    }

    /**
     * Find weight combination to match target (for max range).
     */
    private function findWeightCombination($target, $availableWeights)
    {
        // First check if exact match exists
        if (in_array($target, $availableWeights)) {
            return $target;
        }

        // Filter weights less than or equal to target
        $filteredWeights = array_filter($availableWeights, function($w) use ($target) {
            return $w <= $target;
        });

        if (empty($filteredWeights)) {
            return $this->findClosest($target, $availableWeights);
        }

        // Sort in descending order
        rsort($filteredWeights);

        $sum = 0;
        $usedWeights = [];

        foreach ($filteredWeights as $weight) {
            if ($sum + $weight <= $target) {
                $sum += $weight;
                $usedWeights[] = $weight;
            }
        }

        // If we got close enough (within 0.001), return the sum
        if ($sum > 0 && abs($sum - $target) < 0.001) {
            return $sum;
        }

        // If no exact combination, return closest single weight
        return $this->findClosest($target, $availableWeights);
    }

    /**
     * Check if this weight set is currently valid.
     */
    public function isValid()
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->valid_upto && $this->valid_upto->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Scope a query to only include active weight sets.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function($q) {
                $q->whereNull('valid_upto')
                    ->orWhere('valid_upto', '>=', now());
            });
    }

    /**
     * Get formatted traceability information.
     */
    public function getTraceabilityStatement()
    {
        if ($this->traceability) {
            return $this->traceability;
        }

        return "Traceable to National/International standards via accredited calibration laboratory.";
    }

    /**
     * Get the standard uncertainty for a given mass.
     */
    public function getStandardUncertainty($mass = null)
    {
        // Default uncertainty based on typical class F1 weights
        if ($mass && $mass > 0) {
            // Uncertainty typically 1/3 of class tolerance
            $uncertainty = $mass * 0.000001; // 0.0001% of mass
            return max($uncertainty, 0.000001);
        }

        return 0.000001;
    }
}
