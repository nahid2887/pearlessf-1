<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TachometerStandard extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'certificate_id',
        'company_id',
        'name',
        'equipment_name',
        'type',
        'sr_id_no',
        'model_no',
        'serial_no',
        'manufacturer',
        'calibration_date',
        'valid_upto',
        'range_min',
        'range_max',
        'unit',
        'resolution',
        'accuracy',
        'expanded_uncertainty',
        'traceability',
        'work_order_no',
        'calibrated_by',
        'checked_by',
        'environment',
        'cal_procedure',
        'ref_standard',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'calibration_date' => 'date',
        'valid_upto' => 'date',
        'range_min' => 'decimal:4',
        'range_max' => 'decimal:4',
        'accuracy' => 'decimal:4',
        'expanded_uncertainty' => 'decimal:6',
        'is_active' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function testData()
    {
        return $this->hasMany(TachometerTestData::class, 'tachometer_standard_id')->orderBy('point_number');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
