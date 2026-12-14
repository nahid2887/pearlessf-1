<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StandardCertificate extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     */
    protected $table = 'standard_certificates';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'order_id',
        'certificate_number',
        'certificate_date',
        'issue_date',
        'next_calibration_date',
        'company_id',
        'customer_name',
        'company_address',
        'receipt_no',
        'receipt_date',
        'calibrated_at',
        'condition_on_receipt',
        'location',
        'equipment_description',
        'range_min',
        'range_max',
        'least_count',
        'least_count_unit',
        'make',
        'model_no',
        'serial_no',
        'identification_no',
        'equipment_class',
        'weight_set_id',
        'sr_id_no',
        'traceability',
        'standard_valid_upto',
        'work_instruction_no',
        'ref_standard_no',
        'ambient_temperature',
        'ambient_humidity',
        'repeatability_50_mean',
        'repeatability_50_std_dev',
        'repeatability_100_mean',
        'repeatability_100_std_dev',
        'authorized_signatory',
        'authorized_designation',
        'calibrated_by',
        'calibrated_designation',
        'laboratory_incharge',
        'remarks',
        'notes',
        'status',
        'pdf_path',
        'original_filename',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'certificate_date' => 'date',
        'issue_date' => 'date',
        'next_calibration_date' => 'date',
        'receipt_date' => 'date',
        'standard_valid_upto' => 'date',
        'range_min' => 'decimal:10',
        'range_max' => 'decimal:10',
        'least_count' => 'decimal:10',
        'ambient_temperature' => 'decimal:2',
        'ambient_humidity' => 'decimal:2',
        'repeatability_50_mean' => 'decimal:10',
        'repeatability_50_std_dev' => 'decimal:10',
        'repeatability_100_mean' => 'decimal:10',
        'repeatability_100_std_dev' => 'decimal:10',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the company that owns the certificate.
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the weight set used for this certificate.
     */
    public function weightSet()
    {
        return $this->belongsTo(WeightSet::class, 'weight_set_id');
    }

    /**
     * Get the balance standard (alias for weightSet - for backward compatibility with controller)
     */
    public function balanceStandard()
    {
        // This is an alias for the weightSet relationship
        return $this->belongsTo(WeightSet::class, 'weight_set_id');
    }

    /**
     * Get the reference standard used for this certificate.
     * This links to the ReferenceStandard model using ref_standard_no field.
     */
    public function referenceStandard()
    {
        return $this->belongsTo(ReferenceStandard::class, 'ref_standard_no', 'reference_standard');
    }

    /**
     * Get the repeatability test data.
     */
    public function repeatabilityData()
    {
        return $this->hasMany(RepeatabilityTestData::class, 'certificate_id');
    }

    /**
     * Get the eccentricity test data.
     */
    public function eccentricityData()
    {
        return $this->hasMany(EccentricityTestData::class, 'certificate_id');
    }

    /**
     * Get the linearity test data.
     */
    public function linearityData()
    {
        return $this->hasMany(LinearityTestData::class, 'certificate_id')->orderBy('serial_no');
    }

    /**
     * Get the uncertainty budget.
     */
    public function uncertaintyBudget()
    {
        return $this->hasOne(UncertaintyBudget::class, 'certificate_id');
    }

    /**
     * Get full range as formatted string.
     */
    public function getFormattedRangeAttribute()
    {
        return $this->range_min . ' - ' . $this->range_max . ' ' . ($this->least_count_unit ?? 'g');
    }

    /**
     * Check if certificate is expired.
     */
    public function isExpired()
    {
        return $this->next_calibration_date && $this->next_calibration_date->isPast();
    }

    /**
     * Get status badge class.
     */
    public function getStatusBadgeClass()
    {
        return match($this->status) {
        'draft' => 'secondary',
            'issued' => 'success',
            'cancelled' => 'danger',
            'expired' => 'warning',
            default => 'secondary',
        };
    }

    /**
     * Scope for active/valid certificates.
     */
    public function scopeValid($query)
    {
        return $query->where('status', 'issued')
            ->where('next_calibration_date', '>=', now());
    }

    /**
     * Scope for expired certificates.
     */
    public function scopeExpired($query)
    {
        return $query->where('next_calibration_date', '<', now());
    }

    /**
     * Accessor to get the work instruction number from the reference standard.
     */
    public function getWorkInstructionNumberAttribute()
    {
        if ($this->referenceStandard) {
            return $this->referenceStandard->work_instruction_number;
        }
        return $this->attributes['work_instruction_no'] ?? null;
    }

    /**
     * Accessor to get the reference standard display name.
     */
    public function getReferenceStandardDisplayAttribute()
    {
        if ($this->referenceStandard) {
            return $this->referenceStandard->reference_standard;
        }
        return $this->attributes['ref_standard_no'] ?? null;
    }
}
