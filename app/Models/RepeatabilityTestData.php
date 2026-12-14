<?php
// app/Models/RepeatabilityTestData.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RepeatabilityTestData extends Model
{
    use HasFactory;

    protected $fillable = [
        'certificate_id',
        'reading_number',
        'fifty_percent_reading',
        'hundred_percent_reading',
        'mean_value',
        'standard_deviation',
        'type_a_uncertainty',
    ];

    protected $casts = [
        'fifty_percent_reading' => 'decimal:10',
        'hundred_percent_reading' => 'decimal:10',
        'mean_value' => 'decimal:10',
        'standard_deviation' => 'decimal:10',
        'type_a_uncertainty' => 'decimal:10',
    ];

    public function certificate()
    {
        return $this->belongsTo(StandardCertificate::class, 'certificate_id');
    }
}
