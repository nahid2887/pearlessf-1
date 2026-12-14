<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'house',
        'city',
        'zip_code',
        'contact_primary',
        'contact_alternative',
        'email_primary',
        'email_alternative',
        'logo',
        'payment_status',
    ];

    protected $casts = [
        'payment_status' => 'string',
    ];

    // Relationships
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // Accessors
    public function getFullAddressAttribute()
    {
        $address = [];
        if ($this->house) $address[] = $this->house;
        if ($this->city) $address[] = $this->city;
        if ($this->zip_code) $address[] = $this->zip_code;
        return implode(', ', $address) ?: 'N/A';
    }

    public function getAddressAttribute()
    {
        $address = [];
        if ($this->house) $address[] = $this->house;
        if ($this->city) $address[] = $this->city;
        if ($this->zip_code) $address[] = $this->zip_code;
        return implode(', ', $address) ?: '';
    }

    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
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

    public function getInitialAttribute()
    {
        return strtoupper(substr($this->name, 0, 1));
    }

    // Order Statistics Methods
    public function getTotalOrdersCountAttribute()
    {
        return $this->orders->count();
    }

    public function getCompletedOrdersCountAttribute()
    {
        return $this->orders->where('work_status', 'completed')->count();
    }

    public function getOngoingOrdersCountAttribute()
    {
        return $this->orders->where('work_status', 'ongoing')->count();
    }

    public function getNotPaidOrdersCountAttribute()
    {
        return $this->orders->where('work_status', 'not_paid')->count();
    }

    public function getClosedOrdersCountAttribute()
    {
        return $this->orders->where('work_status', 'closed')->count();
    }

    public function getPendingPaymentsCountAttribute()
    {
        return $this->orders->where('payment_status', 'pending')->count();
    }

    public function getPaidPaymentsCountAttribute()
    {
        return $this->orders->where('payment_status', 'paid')->count();
    }

    public function getPartialPaymentsCountAttribute()
    {
        return $this->orders->where('payment_status', 'partial')->count();
    }

    public function getLastCalibrationDateAttribute()
    {
        $lastCalibration = $this->orders()
            ->whereNotNull('calibrated_at')
            ->orderBy('calibrated_at', 'desc')
            ->first();

        return $lastCalibration ? $lastCalibration->calibrated_at->format('M d, Y') : 'N/A';
    }

    public function getNextCalibrationDateAttribute()
    {
        $nextCalibration = $this->orders()
            ->whereNotNull('next_calibration_date')
            ->where('next_calibration_date', '>=', now())
            ->orderBy('next_calibration_date', 'asc')
            ->first();

        return $nextCalibration ? $nextCalibration->next_calibration_date->format('M d, Y') : 'N/A';
    }

    public function getTotalOrderAmountAttribute()
    {
        return $this->orders->sum('total_amount');
    }

    public function getTotalPaidAmountAttribute()
    {
        return $this->orders->sum('paid_amount');
    }

    public function getTotalDueAmountAttribute()
    {
        return $this->getTotalOrderAmountAttribute() - $this->getTotalPaidAmountAttribute();
    }

    // Scopes for filtering
    public function scopePaymentStatus($query, $status)
    {
        return $query->where('payment_status', $status);
    }

    public function scopeHasOrders($query)
    {
        return $query->has('orders');
    }

    public function scopeWithPendingPayments($query)
    {
        return $query->whereHas('orders', function($q) {
            $q->where('payment_status', 'pending');
        });
    }

    // Helper Methods
    public function updatePaymentStatusBasedOnOrders()
    {
        $pendingCount = $this->getPendingPaymentsCountAttribute();
        $totalOrders = $this->getTotalOrdersCountAttribute();

        if ($pendingCount == 0 && $totalOrders > 0) {
            $this->update(['payment_status' => 'paid']);
        } elseif ($pendingCount > 0 && $pendingCount < $totalOrders) {
            $this->update(['payment_status' => 'partial']);
        } elseif ($pendingCount == $totalOrders && $totalOrders > 0) {
            $this->update(['payment_status' => 'not_paid']);
        }
    }

    public function isPaid()
    {
        return $this->payment_status === 'paid';
    }

    public function isPending()
    {
        return $this->payment_status === 'pending';
    }

    public function isPartial()
    {
        return $this->payment_status === 'partial';
    }

    public function isNotPaid()
    {
        return $this->payment_status === 'not_paid';
    }
}
