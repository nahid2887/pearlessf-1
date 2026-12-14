<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeTestData extends Model
{
    use HasFactory;

    protected $table = 'time_test_data';

    protected $fillable = [
        'time_standard_id',
        'certificate_id',
        'point_number',
        'point_label',
        'specified_time_str',
        'specified_time_seconds',
        'observed_time_str',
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
        'uuc_resolution_unc',
        'human_reaction_unc',
        'std_accuracy_unc',
        'combined_uncertainty',
        'veff',
        'coverage_factor_k',
        'expanded_uncertainty',
        'error_of_uuc',
    ];

    public function timeStandard()
    {
        return $this->belongsTo(TimeStandard::class, 'time_standard_id');
    }
}
