<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LuxTestData extends Model
{
    use HasFactory;

    protected $table = 'lux_test_data';

    protected $fillable = [
        'lux_standard_id',
        'certificate_id',
        'point_number',
        'range_label',
        'uuc_r1',
        'uuc_r2',
        'uuc_r3',
        'uuc_avg',
        'std_r1',
        'std_r2',
        'std_r3',
        'std_avg',
        'error',
        'uncertainty',
    ];

    protected $casts = [
        'uuc_r1' => 'decimal:4',
        'uuc_r2' => 'decimal:4',
        'uuc_r3' => 'decimal:4',
        'uuc_avg' => 'decimal:4',
        'std_r1' => 'decimal:4',
        'std_r2' => 'decimal:4',
        'std_r3' => 'decimal:4',
        'std_avg' => 'decimal:4',
        'error' => 'decimal:4',
        'uncertainty' => 'decimal:4',
    ];

    public function standard()
    {
        return $this->belongsTo(LuxStandard::class, 'lux_standard_id');
    }
}
