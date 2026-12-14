<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AngleStandard extends Model
{
    use HasFactory;

    protected $table = 'angle_standards';

    protected $fillable = [
        'ref_no',
        'use_range',
        'name',
        'sr_id_no',
        'serial_no',
        'certificate_no',
        'cal_date',
        'valid_upto',
        'unc',
        'acc',
        'traceability',
        'material',
        'description',
        'is_active',
        'created_by'
    ];

    protected $casts = [
        'cal_date' => 'date',
        'valid_upto' => 'date',
        'is_active' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get all angle details/blocks for this standard
     */
    public function angleDetails()
    {
        return $this->hasMany(AngleStandardDetail::class, 'angle_standard_id')->orderBy('sort_order');
    }

    /**
     * Alias for weightDetails if generic standard components reference details
     */
    public function details()
    {
        return $this->hasMany(AngleStandardDetail::class, 'angle_standard_id')->orderBy('sort_order');
    }
}
