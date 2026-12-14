<?php
// app/Models/StandardWeightDetail.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StandardWeightDetail extends Model
{
    use HasFactory;

    protected $table = 'standard_weight_details';

    protected $fillable = [
        'balance_standard_id',
        'identifier',
        'weight',
        'weight_unit',
        'std_value_current',
        'std_unc_current',
        'std_value_previous',
        'drift',
        'class',
        'sort_order'
    ];

    protected $casts = [
        'weight' => 'decimal:6',
        'std_value_current' => 'decimal:10',
        'std_unc_current' => 'decimal:10',
        'std_value_previous' => 'decimal:10',
        'drift' => 'decimal:10',
    ];

    public function balanceStandard()
    {
        return $this->belongsTo(BalanceStandard::class, 'balance_standard_id');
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
