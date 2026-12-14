<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PressureTestData extends Model
{
    use HasFactory;

    protected $table = 'pressure_test_data';

    protected $fillable = [
        'pressure_standard_id',
        'certificate_id',
        'point_number',
        'point_label',
        'uuc_reading',
        'std_m1_up',
        'std_m2_down',
        'mean_value',
        'error_value',
        'hysteresis',
        'std_expanded_unc',
        'u_standard',
        'u_resolution',
        'u_zero_dev',
        'u_hysteresis',
        'u_repeatability',
        'combined_uncertainty',
        'coverage_factor_k',
        'expanded_uncertainty',
    ];

    protected $casts = [
        'uuc_reading' => 'decimal:4',
        'std_m1_up' => 'decimal:4',
        'std_m2_down' => 'decimal:4',
        'mean_value' => 'decimal:6',
        'error_value' => 'decimal:6',
        'hysteresis' => 'decimal:6',
        'std_expanded_unc' => 'decimal:6',
        'u_standard' => 'decimal:6',
        'u_resolution' => 'decimal:6',
        'u_zero_dev' => 'decimal:6',
        'u_hysteresis' => 'decimal:6',
        'u_repeatability' => 'decimal:6',
        'combined_uncertainty' => 'decimal:6',
        'coverage_factor_k' => 'decimal:4',
        'expanded_uncertainty' => 'decimal:6',
    ];

    public function standard()
    {
        return $this->belongsTo(PressureStandard::class, 'pressure_standard_id');
    }
}
