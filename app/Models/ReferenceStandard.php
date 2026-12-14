<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferenceStandard extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_standard',
        'work_instruction_number',
        'description',
        'status'
    ];

    protected $casts = [
        'status' => 'string'
    ];

    // Scope for active records
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Get the certificates that use this reference standard.
     */
    public function certificates()
    {
        return $this->hasMany(StandardCertificate::class, 'ref_standard_no', 'reference_standard');
    }

    /**
     * Get the full display name for dropdown.
     */
    public function getDisplayNameAttribute()
    {
        return $this->reference_standard . ' (' . $this->work_instruction_number . ')';
    }
}
