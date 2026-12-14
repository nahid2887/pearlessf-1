<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'task_id',
        'order_id',
        'company_id',
        'created_by',
        'task_name',
        'order_number',
        'receipt_no',
        'total_amount',
        'paid_amount',
        'due_amount',
        'payment_status',
        'invoice_date',
        'due_date',
        'pdf_path',
        'email_sent',
        'email_sent_at',
        'notes',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'due_date' => 'date',
        'email_sent_at' => 'datetime',
        'email_sent' => 'boolean',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_amount' => 'decimal:2',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getPaymentStatusBadgeAttribute()
    {
        $badges = [
            'due' => '<span class="badge badge-warning">Due</span>',
            'paid' => '<span class="badge badge-success">Paid</span>',
            'partial_paid' => '<span class="badge badge-info">Partial Paid</span>',
            'unpaid' => '<span class="badge badge-danger">Unpaid</span>',
        ];

        return $badges[$this->payment_status] ?? '<span class="badge badge-secondary">' . ucfirst(str_replace('_', ' ', (string) $this->payment_status)) . '</span>';
    }

    /**
     * Generate sequential invoice number: INV-YYYY-0001
     */
    public static function generateInvoiceNumber(): string
    {
        $year = now()->format('Y');
        $prefix = "INV-{$year}-";

        $lastInvoice = static::where('invoice_number', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        $nextSequence = 1;
        if ($lastInvoice && preg_match('/(\d+)$/', $lastInvoice->invoice_number, $matches)) {
            $nextSequence = ((int) $matches[1]) + 1;
        }

        return $prefix . str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);
    }
}
