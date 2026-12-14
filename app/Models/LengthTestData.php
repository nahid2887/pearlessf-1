<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LengthTestData extends Model
{
    use HasFactory;

    protected $table = 'length_test_data';

    protected $fillable = [
        'length_standard_id',
        'certificate_id',
        'point_number',
        'point_label',
        'observed_r1',
        'observed_r2',
        'observed_r3',
        'observed_r4',
        'observed_r5',
        'specified_r1',
        'specified_r2',
        'specified_r3',
        'specified_r4',
        'specified_r5',
        'observed_mean',
        'uncertainty_delta',
        'correction',
        'true_value',
        'specified_mean',
        'type_a_std',
        'type_a_uuc',
        'std_certificate',
        'std_drift',
        'human_error',
        'std_resolution',
        'temp_drift',
        'temp_variation',
        'combined_uncertainty',
        'veff',
        'coverage_factor_k',
        'expanded_uncertainty',
        'error_of_uuc',
    ];

    protected $casts = [
        'point_number' => 'integer',
        'observed_r1' => 'decimal:4',
        'observed_r2' => 'decimal:4',
        'observed_r3' => 'decimal:4',
        'specified_r1' => 'decimal:4',
        'specified_r2' => 'decimal:4',
        'specified_r3' => 'decimal:4',
        'observed_mean' => 'decimal:6',
        'uncertainty_delta' => 'decimal:6',
        'correction' => 'decimal:6',
        'true_value' => 'decimal:6',
        'specified_mean' => 'decimal:6',
        'type_a_std' => 'decimal:6',
        'type_a_uuc' => 'decimal:6',
        'std_certificate' => 'decimal:6',
        'std_drift' => 'decimal:6',
        'human_error' => 'decimal:6',
        'std_resolution' => 'decimal:6',
        'temp_drift' => 'decimal:6',
        'temp_variation' => 'decimal:6',
        'combined_uncertainty' => 'decimal:6',
        'veff' => 'decimal:6',
        'coverage_factor_k' => 'decimal:4',
        'expanded_uncertainty' => 'decimal:6',
        'error_of_uuc' => 'decimal:6',
    ];

    public function standard()
    {
        return $this->belongsTo(LengthStandard::class, 'length_standard_id');
    }
}
