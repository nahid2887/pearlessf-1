<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaliperTestData extends Model
{
    use HasFactory;

    protected $table = 'caliper_test_data';

    protected $fillable = [
        'caliper_standard_id',
        'certificate_id',
        'point_number',
        'nominal_size',
        'deviation_um',
        'deviation_mm',
        'standard_value',
        'slip_size_label',
    ];

    protected $casts = [
        'nominal_size' => 'decimal:4',
        'deviation_um' => 'decimal:4',
        'deviation_mm' => 'decimal:6',
        'standard_value' => 'decimal:6',
    ];

    public function standard()
    {
        return $this->belongsTo(CaliperStandard::class, 'caliper_standard_id');
    }
}
