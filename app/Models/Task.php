<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'task_name',
        'order_number',
        'order_name',
        'certificate_number',
        'receipt_no',
        'company_id',
        'assigned_to',
        'assigned_by',
        'payment_status',
        'total_payment',
        'initial_payment',
        'current_status',
        'due_date',
        'completed_at',
        'description',
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'date',
        'total_payment' => 'decimal:2',
        'initial_payment' => 'decimal:2',
        'payable_amount' => 'decimal:2',
    ];

    public const COMPLETED_STATUSES = ['completed', 'completed_without_payment'];

    /** Task IDs already scheduled for completion / payment-completed notification in this request. */
    protected static array $completionQueued = [];
    protected static array $paymentCompletedQueued = [];

    /**
     * Whenever a task becomes completed (from Task pages, certificate generation, or anywhere else):
     *   - If payment is due  -> create + email Invoice PDF (without certificate).
     *   - If payment is paid -> create + email Paid Invoice PDF AND Certificate PDF.
     * Whenever a completed task's payment changes from due/unpaid/partial_paid -> paid:
     *   - Update/create Paid Invoice PDF and email BOTH Paid Invoice PDF AND Certificate PDF.
     */
    protected static function booted()
    {
        static::created(function (Task $task) {
            if (in_array($task->current_status, self::COMPLETED_STATUSES, true)) {
                self::queueCompletionNotification($task->id);
            }
        });

        static::updated(function (Task $task) {
            $statusChangedToCompleted = $task->wasChanged('current_status')
                && in_array($task->current_status, self::COMPLETED_STATUSES, true)
                && !in_array($task->getOriginal('current_status'), self::COMPLETED_STATUSES, true);

            if ($statusChangedToCompleted) {
                self::queueCompletionNotification($task->id);
                return;
            }

            $paymentChanged = $task->wasChanged('payment_status')
                && $task->payment_status !== $task->getOriginal('payment_status');

            if ($paymentChanged && in_array($task->current_status, self::COMPLETED_STATUSES, true)) {
                if ($task->payment_status === 'paid') {
                    self::queuePaymentCompletedNotification($task->id);
                } else {
                    self::queueCompletionNotification($task->id);
                }
            }
        });
    }

    protected static function queueCompletionNotification(int $taskId): void
    {
        if (isset(self::$completionQueued[$taskId])) {
            return;
        }
        self::$completionQueued[$taskId] = true;
        $userId = auth()->id();

        app()->terminating(function () use ($taskId, $userId) {
            try {
                $task = Task::with(['company', 'order'])->find($taskId);
                if ($task && in_array($task->current_status, self::COMPLETED_STATUSES, true)) {
                    \App\Services\InvoiceService::handleTaskCompleted($task, $userId);
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Task completion notification failed for task ' . $taskId . ': ' . $e->getMessage());
            }
        });
    }

    protected static function queuePaymentCompletedNotification(int $taskId): void
    {
        if (isset(self::$paymentCompletedQueued[$taskId]) || isset(self::$completionQueued[$taskId])) {
            return;
        }
        self::$paymentCompletedQueued[$taskId] = true;
        $userId = auth()->id();

        app()->terminating(function () use ($taskId, $userId) {
            try {
                $task = Task::with(['company', 'order'])->find($taskId);
                if ($task && $task->payment_status === 'paid' && in_array($task->current_status, self::COMPLETED_STATUSES, true)) {
                    \App\Services\InvoiceService::handlePaymentCompleted($task, $userId);
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Task payment completion notification failed for task ' . $taskId . ': ' . $e->getMessage());
            }
        });
    }

    // Relationships
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function certificate()
    {
        return $this->belongsTo(StandardCertificate::class, 'certificate_number', 'certificate_number');
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function activities()
    {
        return $this->hasMany(TaskActivity::class)->orderBy('created_at', 'desc');
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class)->latestOfMany();
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function latestCertificate()
    {
        if ($this->order_id) {
            $cert = StandardCertificate::where('order_id', $this->order_id)->orderBy('updated_at', 'desc')->first();
            if ($cert) return $cert;
        }
        if (isset($this->attributes['certificate_number']) && !empty($this->attributes['certificate_number'])) {
            $cert = StandardCertificate::where('certificate_number', $this->attributes['certificate_number'])->orderBy('updated_at', 'desc')->first();
            if ($cert) return $cert;
        }
        return null;
    }

    // Accessors
    public function getCertificateNumberAttribute($value)
    {
        if ($this->order_id) {
            $cert = StandardCertificate::where('order_id', $this->order_id)->orderBy('updated_at', 'desc')->first();
            if ($cert && !empty($cert->certificate_number)) {
                return $cert->certificate_number;
            }
        }

        return $value ?: null;
    }

    public function getPaymentStatusBadgeAttribute()
    {
        $badges = [
            'due' => '<span class="badge badge-warning">Due</span>',
            'paid' => '<span class="badge badge-success">Paid</span>',
            'partial_paid' => '<span class="badge badge-info">Partial Paid</span>',
            'unpaid' => '<span class="badge badge-danger">Unpaid</span>',
        ];
        return $badges[$this->payment_status] ?? '<span class="badge badge-secondary">Unknown</span>';
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'open' => '<span class="badge badge-primary">Open</span>',
            'ongoing' => '<span class="badge badge-warning">Ongoing</span>',
            'closed_by_owner' => '<span class="badge badge-info">Closed by Owner</span>',
            'completed_without_payment' => '<span class="badge badge-secondary">Completed w/o Payment</span>',
            'completed' => '<span class="badge badge-success">Completed</span>',
        ];
        return $badges[$this->current_status] ?? '<span class="badge badge-secondary">Unknown</span>';
    }

    public function getPayableAmountAttribute()
    {
        return $this->total_payment - $this->initial_payment;
    }

    // Scopes
    public function scopeOpen($query)
    {
        return $query->where('current_status', 'open');
    }

    public function scopeOngoing($query)
    {
        return $query->where('current_status', 'ongoing');
    }

    public function scopeCompleted($query)
    {
        return $query->where('current_status', 'completed');
    }

    public function scopeAssignedToUser($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    public function scopeWithoutCertificate($query)
    {
        $existingOrderIds = StandardCertificate::whereNotNull('order_id')->pluck('order_id')->filter()->unique()->toArray();
        $existingCertNumbers = StandardCertificate::whereNotNull('certificate_number')->pluck('certificate_number')->filter()->unique()->toArray();

        return $query->where(function ($q) use ($existingCertNumbers) {
            $q->whereNull('certificate_number')
              ->orWhere('certificate_number', '')
              ->orWhereNotIn('certificate_number', $existingCertNumbers);
        })
        ->whereNotIn('current_status', ['completed', 'closed_by_owner', 'completed_without_payment'])
        ->where(function ($q) use ($existingOrderIds) {
            $q->whereNull('order_id')
              ->orWhereNotIn('order_id', $existingOrderIds);
        });
    }

    // Activity Logging Methods
    public function logActivity($action, $userId, $oldStatus = null, $newStatus = null, $comment = null)
    {
        return $this->activities()->create([
            'task_id' => $this->id,
            'user_id' => $userId,
            'action' => $action,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'comment' => $comment,
        ]);
    }
}
