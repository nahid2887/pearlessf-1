<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AngleStandardDetail extends Model
{
    use HasFactory;

    protected $table = 'angle_standard_details';

    protected $fillable = [
        'angle_standard_id',
        'identifier',
        'nominal_angle',
        'angle_unit',
        'std_value_current',
        'std_unc_current',
        'std_value_previous',
        'drift',
        'material_grade',
        'sort_order',
    ];

    protected $casts = [
        'nominal_angle' => 'decimal:6',
        'std_value_current' => 'decimal:10',
        'std_unc_current' => 'decimal:10',
        'std_value_previous' => 'decimal:10',
        'drift' => 'decimal:10',
        'sort_order' => 'integer',
    ];

    public function angleStandard()
    {
        return $this->belongsTo(AngleStandard::class, 'angle_standard_id');
    }
}
