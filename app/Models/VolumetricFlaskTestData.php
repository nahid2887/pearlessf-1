<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VolumetricFlaskTestData extends Model
{
    use HasFactory;

    protected $table = 'volumetric_flask_test_data';

    protected $fillable = [
        'standard_certificate_id',
        'point_number',
        'reading_label',
        'nominal_value',
        'm1',
        'm2',
        'm3',
        'avg_mass',
        'measured_volume',
        'error',
        'uncertainty',
    ];

    public function certificate()
    {
        return $this->belongsTo(StandardCertificate::class, 'standard_certificate_id');
    }
}
