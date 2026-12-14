<?php
// app/Models/LinearityTestData.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinearityTestData extends Model
{
    use HasFactory;

    protected $fillable = [
        'certificate_id',
        'serial_no',
        'applied_mass',
        'test_reading',
        'error',
        'uncertainty',
    ];

    protected $casts = [
        'applied_mass' => 'decimal:10',
        'test_reading' => 'decimal:10',
        'error' => 'decimal:10',
        'uncertainty' => 'decimal:10',
    ];

    public function certificate()
    {
        return $this->belongsTo(StandardCertificate::class, 'certificate_id');
    }
}
