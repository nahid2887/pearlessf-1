<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlasswareTestData extends Model
{
    use HasFactory;

    protected $table = 'glassware_test_data';

    protected $fillable = [
        'glassware_standard_id',
        'certificate_id',
        'point_number',
        'nominal_value',
        'reading_label',
        'm1',
        'm2',
        'm3',
        'avg_mass',
        'measured_volume',
        'error',
        'uncertainty',
        'remarks',
    ];

    protected $casts = [
        'nominal_value' => 'decimal:4',
        'm1' => 'decimal:4',
        'm2' => 'decimal:4',
        'm3' => 'decimal:4',
        'avg_mass' => 'decimal:4',
        'measured_volume' => 'decimal:6',
        'error' => 'decimal:6',
        'uncertainty' => 'decimal:6',
    ];

    public function standard()
    {
        return $this->belongsTo(GlasswareStandard::class, 'glassware_standard_id');
    }
}
