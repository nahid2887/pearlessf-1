<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeadWeightStandard extends Model
{
    use HasFactory;

    protected $table = 'dead_weight_standards';

    protected $fillable = [
        'use_range',
        'name',
        'sr_id_no',
        'class',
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
     * Get all weight details for this dead weight standard (STD Tab)
     */
    public function weightDetails()
    {
        return $this->hasMany(DeadWeightDetail::class, 'dead_weight_standard_id')->orderBy('sort_order');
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
