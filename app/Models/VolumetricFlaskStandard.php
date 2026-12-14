<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VolumetricFlaskStandard extends Model
{
    use HasFactory;

    protected $table = 'volumetric_flask_standards';

    protected $fillable = [
        'name',
        'sr_id_no',
        'valid_upto',
        'traceability',
        'range',
        'resolution',
        'linearity',
        'uncertainty',
        'remarks',
        'is_active',
    ];

    protected $casts = [
        'valid_upto' => 'date',
        'is_active'  => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
