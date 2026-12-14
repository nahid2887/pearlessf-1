<?php
// app/Models/EccentricityTestData.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EccentricityTestData extends Model
{
    use HasFactory;

    protected $fillable = [
        'certificate_id',
        'position',
        'test_reading',
        'deviation_from_centre',
        'd1',
        'd2',
    ];

    protected $casts = [
        'test_reading' => 'decimal:10',
        'deviation_from_centre' => 'decimal:10',
        'd1' => 'decimal:10',
        'd2' => 'decimal:10',
    ];

    public function certificate()
    {
        return $this->belongsTo(StandardCertificate::class, 'certificate_id');
    }
}
