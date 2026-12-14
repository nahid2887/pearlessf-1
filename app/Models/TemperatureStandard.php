<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TemperatureStandard extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'temperature_standards';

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
        'max_capacity',
        'resolution',
        'accuracy',
        'traceability',
        'work_order_no',
        'calibrated_by',
        'checked_by',
        'environment',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'calibration_date' => 'date',
        'valid_upto' => 'date',
        'resolution' => 'decimal:4',
        'accuracy' => 'decimal:4',
        'max_capacity' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function testData()
    {
        return $this->hasMany(TemperatureTestData::class, 'temperature_standard_id')->orderBy('point_number');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
