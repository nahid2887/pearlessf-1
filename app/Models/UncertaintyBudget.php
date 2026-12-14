<?php
// app/Models/UncertaintyBudget.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UncertaintyBudget extends Model
{
    use HasFactory;

    protected $fillable = [
        'certificate_id',
        'type_a_uncertainty',
        'degrees_freedom_a',
        'mean_value',
        'standard_deviation',
        'u1_standard_uncertainty',
        'u1_value',
        'u2_drift_uncertainty',
        'u2_value',
        'u3_temperature_uncertainty',
        'u3_value',
        'u4_resolution_uncertainty',
        'u4_value',
        'u5_eccentricity_uncertainty',
        'max_eccentricity_deviation',
        'combined_uncertainty',
        'coverage_factor',
        'expanded_uncertainty',
        'effective_degrees_freedom',
    ];

    protected $casts = [
        'type_a_uncertainty' => 'decimal:10',
        'mean_value' => 'decimal:10',
        'standard_deviation' => 'decimal:10',
        'u1_standard_uncertainty' => 'decimal:10',
        'u2_drift_uncertainty' => 'decimal:10',
        'u3_temperature_uncertainty' => 'decimal:10',
        'u4_resolution_uncertainty' => 'decimal:10',
        'u5_eccentricity_uncertainty' => 'decimal:10',
        'combined_uncertainty' => 'decimal:10',
        'expanded_uncertainty' => 'decimal:10',
        'effective_degrees_freedom' => 'decimal:2',
    ];

    public function certificate()
    {
        return $this->belongsTo(StandardCertificate::class, 'certificate_id');
    }

    /**
     * Get formatted combined uncertainty.
     */
    public function getFormattedCombinedAttribute()
    {
        return number_format($this->combined_uncertainty, 6) . ' g';
    }

    /**
     * Get formatted expanded uncertainty.
     */
    public function getFormattedExpandedAttribute()
    {
        return number_format($this->expanded_uncertainty, 6) . ' g (k=' . $this->coverage_factor . ')';
    }
}
