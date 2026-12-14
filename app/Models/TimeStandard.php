<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TimeStandard extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'time_standards';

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
        'is_active' => 'boolean',
    ];

    public function testData()
    {
        return $this->hasMany(TimeTestData::class, 'time_standard_id')->orderBy('point_number');
    }

    public function certificate()
    {
        return $this->belongsTo(StandardCertificate::class, 'certificate_id');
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
