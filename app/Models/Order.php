<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'order_number',
        'receipt_no',
        'total_order',
        'completed_order',
        'ongoing_order',
        'payment_status',
        'work_status',
        'calibrated_at',
        'last_calibration_date',
        'next_calibration_date',
        'order_date',
        'due_date',
        'completed_at',
        'closed_at',
        'total_amount',
        'paid_amount',
        'description',
        'calibration_notes',
        'certificate_number',
    ];

    protected $casts = [
        'order_date' => 'date',
        'due_date' => 'date',
        'calibrated_at' => 'date',
        'last_calibration_date' => 'date',
        'next_calibration_date' => 'date',
        'completed_at' => 'date',
        'closed_at' => 'date',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    // Relationships
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'order_id');
    }

    public function certificates()
    {
        return $this->hasMany(StandardCertificate::class, 'order_id');
    }

    // Accessors
    public function getRemainingAmountAttribute()
    {
        return $this->total_amount - $this->paid_amount;
    }

    public function getPaymentStatusBadgeAttribute()
    {
        $badges = [
            'pending' => '<span class="badge badge-warning">Pending</span>',
            'paid' => '<span class="badge badge-success">Paid</span>',
            'partial' => '<span class="badge badge-info">Partial</span>',
            'not_paid' => '<span class="badge badge-danger">Not Paid</span>',
        ];
        return $badges[$this->payment_status] ?? '<span class="badge badge-secondary">Unknown</span>';
    }

    public function getWorkStatusBadgeAttribute()
    {
        $badges = [
            'ongoing' => '<span class="badge badge-primary">Ongoing</span>',
            'completed' => '<span class="badge badge-success">Completed</span>',
            'not_paid' => '<span class="badge badge-danger">Not Paid</span>',
            'closed' => '<span class="badge badge-secondary">Closed</span>',
        ];
        return $badges[$this->work_status] ?? '<span class="badge badge-secondary">Unknown</span>';
    }

    // Mutators
    public function setCalibratedAtAttribute($value)
    {
        $this->attributes['calibrated_at'] = $value;
        if ($value) {
            $this->attributes['last_calibration_date'] = $value;
            // Set next calibration date to 1 year later (adjust as needed)
            $this->attributes['next_calibration_date'] = date('Y-m-d', strtotime($value . ' +1 year'));
        }
    }

    // Scopes
    public function scopeOngoing($query)
    {
        return $query->where('work_status', 'ongoing');
    }

    public function scopeCompleted($query)
    {
        return $query->where('work_status', 'completed');
    }

    public function scopeNotPaid($query)
    {
        return $query->where('work_status', 'not_paid');
    }

    /**
     * Get orders that do not yet have any certificate created.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string|array|null $typeKeywords Ignored (enforces single certificate per order/task)
     * @param int|null $excludeCertificateId Optional certificate ID if editing
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithoutCertificateType($query, $typeKeywords = null, $excludeCertificateId = null)
    {
        return $this->scopeWithoutCertificate($query, $excludeCertificateId);
    }

    /**
     * Get orders that do not have any certificate created yet.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int|null $excludeCertificateId Optional certificate ID if editing
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithoutCertificate($query, $excludeCertificateId = null)
    {
        $certQuery = StandardCertificate::query();
        if ($excludeCertificateId) {
            $certQuery->where('id', '!=', $excludeCertificateId);
        }

        $existingOrderIds = (clone $certQuery)->whereNotNull('order_id')->pluck('order_id')->filter()->unique()->toArray();
        $existingReceipts = (clone $certQuery)->whereNotNull('receipt_no')->pluck('receipt_no')->filter()->unique()->toArray();

        return $query->whereNotIn('id', $existingOrderIds)
            ->where(function($q) use ($existingReceipts) {
                if (!empty($existingReceipts)) {
                    $q->whereNotIn('receipt_no', $existingReceipts)
                      ->orWhereNull('receipt_no');
                }
            });
    }

    /**
     * Get the next order number starting from 0001.
     */
    public static function getNextOrderNumber()
    {
        $lastOrder = static::orderBy('id', 'desc')->first();
        if (!$lastOrder) {
            return '0001';
        }

        if (preg_match('/(\d+)/', $lastOrder->order_number, $matches)) {
            $nextNum = intval($matches[1]) + 1;
            return str_pad($nextNum, 4, '0', STR_PAD_LEFT);
        }

        return str_pad($lastOrder->id + 1, 4, '0', STR_PAD_LEFT);
    }

    public function scopeClosed($query)
    {
        return $query->where('work_status', 'closed');
    }

    public function scopePaymentPending($query)
    {
        return $query->where('payment_status', 'pending');
    }

    public function scopePaymentPaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    // Helper methods
    public function markAsCompleted()
    {
        $this->update([
            'work_status' => 'completed',
            'completed_at' => now(),
            'completed_order' => $this->total_order,
            'ongoing_order' => 0,
        ]);
    }

    public function markAsClosed()
    {
        $this->update([
            'work_status' => 'closed',
            'closed_at' => now(),
        ]);
    }

    public function markAsPaid()
    {
        $this->update([
            'payment_status' => 'paid',
            'paid_amount' => $this->total_amount,
        ]);
    }

    public function updateOrderQuantities()
    {
        $this->update([
            'ongoing_order' => $this->total_order - $this->completed_order,
        ]);

        if ($this->completed_order >= $this->total_order && $this->total_order > 0) {
            $this->markAsCompleted();
        }
    }
}
