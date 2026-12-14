<?php
// app/Models/BalanceStandard.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BalanceStandard extends Model
{
    use HasFactory;

    protected $table = 'balance_standards';

    protected $fillable = [
        'use_range',
        'name',
        'sr_id_no',
        'valid_upto',
        'traceability',
        'description',
        'is_active',
        'created_by'
    ];

    protected $casts = [
        'valid_upto' => 'date',
        'is_active' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all weight details for this standard (STD Tab)
     * IMPORTANT: This relationship is required for sr-details page
     */
    public function weightDetails()
    {
        return $this->hasMany(StandardWeightDetail::class, 'balance_standard_id')->orderBy('sort_order');
    }

    /**
     * Get all repeatability test data for this standard (CERT Tab)
     */
    public function repeatabilityTests()
    {
        return $this->hasMany(RepeatabilityTestData::class, 'balance_standard_id');
    }

    /**
     * Get all eccentricity test data for this standard (CERT Tab)
     */
    public function eccentricityTests()
    {
        return $this->hasMany(EccentricityTestData::class, 'balance_standard_id');
    }

    /**
     * Get all linearity test data for this standard (CERT Tab)
     */
    public function linearityTests()
    {
        return $this->hasMany(LinearityTestData::class, 'balance_standard_id');
    }

    /**
     * Get all uncertainty budgets for this standard (UNC Tab)
     */
    public function uncertaintyBudgets()
    {
        return $this->hasMany(UncertaintyBudget::class, 'balance_standard_id');
    }

    /**
     * Get the certificate for this standard (CERT Tab - One to One)
     */
    public function certificate()
    {
        return $this->hasOne(StandardCertificate::class, 'balance_standard_id');
    }

    /**
     * Get active uncertainty budget (most recent)
     */
    public function activeUncertaintyBudget()
    {
        return $this->hasOne(UncertaintyBudget::class, 'balance_standard_id')->latest();
    }

    /**
     * Check if standard has all test data completed
     */
    public function isTestDataComplete()
    {
        $repeatabilityCount = $this->repeatabilityTests()->count();
        $eccentricityCount = $this->eccentricityTests()->count();
        $linearityCount = $this->linearityTests()->count();

        return $repeatabilityCount >= 10 && $eccentricityCount >= 5 && $linearityCount >= 3;
    }

    /**
     * Get test data completion status
     */
    public function getTestDataCompletionStatus()
    {
        return [
            'repeatability' => $this->repeatabilityTests()->count(),
            'eccentricity' => $this->eccentricityTests()->count(),
            'linearity' => $this->linearityTests()->count(),
            'is_complete' => $this->isTestDataComplete()
        ];
    }

    /**
     * Check if standard has uncertainty calculated
     */
    public function hasUncertaintyCalculated()
    {
        return $this->uncertaintyBudgets()->exists();
    }

    /**
     * Get the latest uncertainty budget
     */
    public function getLatestUncertaintyBudget()
    {
        return $this->uncertaintyBudgets()->latest()->first();
    }

    /**
     * Scope for active standards
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for expired standards
     */
    public function scopeExpired($query)
    {
        return $query->where('valid_upto', '<', now());
    }

    /**
     * Scope for standards expiring soon (within 30 days)
     */
    public function scopeExpiringSoon($query)
    {
        return $query->where('valid_upto', '>=', now())
            ->where('valid_upto', '<=', now()->addDays(30));
    }
}
