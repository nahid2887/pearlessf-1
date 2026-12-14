<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeadWeightDetail extends Model
{
    use HasFactory;

    protected $table = 'dead_weight_details';

    protected $fillable = [
        'dead_weight_standard_id',
        'identifier',
        'denomination',
        'weight',
        'weight_unit',
        'lc_std_balance',
        'std_value_current',
        'std_unc_current',
        'std_value_previous',
        'drift',
        'class',
        'sr_id',
        'cmc',
        'sort_order'
    ];

    protected $casts = [
        'denomination' => 'decimal:6',
        'weight' => 'decimal:6',
        'std_value_current' => 'decimal:10',
        'std_unc_current' => 'decimal:10',
        'std_value_previous' => 'decimal:10',
        'drift' => 'decimal:10',
    ];

    public function deadWeightStandard()
    {
        return $this->belongsTo(DeadWeightStandard::class, 'dead_weight_standard_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if ($model->std_value_current !== null && $model->std_value_previous !== null) {
                $model->drift = $model->std_value_current - $model->std_value_previous;
            }
        });
    }
}
