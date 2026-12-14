<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TachometerTestData extends Model
{
    use HasFactory;

    protected $table = 'tachometer_test_data';

    protected $fillable = [
        'tachometer_standard_id',
        'certificate_id',
        'point_number',
        'nominal_setting',
        'mode',
        'standard_reading',
        'uuc_r1',
        'uuc_r2',
        'uuc_r3',
        'uuc_avg',
        'error',
        'uncertainty',
        'remarks',
    ];

    protected $casts = [
        'point_number' => 'integer',
        'nominal_setting' => 'decimal:4',
        'standard_reading' => 'decimal:4',
        'uuc_r1' => 'decimal:4',
        'uuc_r2' => 'decimal:4',
        'uuc_r3' => 'decimal:4',
        'uuc_avg' => 'decimal:4',
        'error' => 'decimal:4',
        'uncertainty' => 'decimal:4',
    ];

    public function standard()
    {
        return $this->belongsTo(TachometerStandard::class, 'tachometer_standard_id');
    }
}
