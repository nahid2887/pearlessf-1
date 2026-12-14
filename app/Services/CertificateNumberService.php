<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Company;
use App\Models\StandardCertificate;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CertificateNumberService
{
    /**
     * Generate Receipt Number format: PCSL-YYMMDD-XXXXX
     *
     * Part 1: PCSL (fixed)
     * Part 2: YYMMDD (Date from Task due_date, Order due_date, or orderDate)
     * Part 3: XXXXX (5 digits: 1-based daily sequence of company reports on that day)
     *
     * @param int|string $companyId
     * @param string|Carbon|null $orderDate
     * @param int|null $orderId
     * @param int|null $taskId
     * @return string
     */
    public static function generateReceiptNumber($companyId, $orderDate = null, $orderId = null, $taskId = null)
    {
        $dateObj = null;

        // Priority 1: Check Task Due Date if taskId or orderId is provided
        if ($taskId) {
            $task = Task::find($taskId);
            if ($task && $task->due_date) {
                $dateObj = Carbon::parse($task->due_date);
            }
        }

        if (!$dateObj && $orderId) {
            $task = Task::where('order_id', $orderId)->whereNotNull('due_date')->first();
            if ($task && $task->due_date) {
                $dateObj = Carbon::parse($task->due_date);
            } else {
                $order = Order::find($orderId);
                if ($order && $order->due_date) {
                    $dateObj = Carbon::parse($order->due_date);
                } elseif ($order && $order->order_date) {
                    $dateObj = Carbon::parse($order->order_date);
                }
            }
        }

        if (!$dateObj && !empty($orderDate)) {
            try {
                $dateObj = Carbon::parse($orderDate);
            } catch (\Exception $e) {
                $dateObj = null;
            }
        }

        if (!$dateObj) {
            $dateObj = Carbon::today();
        }

        $yymmdd = $dateObj->format('ymd');
        $dateString = $dateObj->format('Y-m-d');

        if (empty($companyId)) {
            return "PCSL-{$yymmdd}-00001";
        }

        $companyId = (int)$companyId;

        // 1. If orderId is provided, check if it already has a receipt_no saved
        if ($orderId) {
            $existingOrder = Order::find($orderId);
            if ($existingOrder && !empty($existingOrder->receipt_no) && strpos($existingOrder->receipt_no, "PCSL-{$yymmdd}-") === 0) {
                return $existingOrder->receipt_no;
            }
        }

        // 2. Check if this company already has an existing certificate or receipt on this date (PCSL-YYMMDD-XXXXX)
        $pattern = "PCSL-{$yymmdd}-%";
        
        // Check StandardCertificate for this company on this date
        $companyCert = StandardCertificate::where('company_id', $companyId)
            ->where(function ($q) use ($pattern) {
                $q->where('certificate_number', 'like', $pattern)
                  ->orWhere('receipt_no', 'like', $pattern);
            })
            ->orderBy('id', 'asc')
            ->first();

        if ($companyCert) {
            $certNum = $companyCert->certificate_number ?: $companyCert->receipt_no;
            if (preg_match('/^PCSL-' . $yymmdd . '-(\d{5})/', $certNum, $m)) {
                return "PCSL-{$yymmdd}-{$m[1]}";
            }
        }

        // Check Order for this company on this date
        $companyOrder = Order::where('company_id', $companyId)
            ->where(function ($q) use ($pattern, $dateString) {
                $q->where('receipt_no', 'like', $pattern)
                  ->orWhere('certificate_number', 'like', $pattern)
                  ->orWhereDate('order_date', $dateString);
            })
            ->whereNotNull('receipt_no')
            ->orderBy('id', 'asc')
            ->first();

        if ($companyOrder && !empty($companyOrder->receipt_no)) {
            if (preg_match('/^PCSL-' . $yymmdd . '-(\d{5})/', $companyOrder->receipt_no, $m)) {
                return "PCSL-{$yymmdd}-{$m[1]}";
            }
        }

        // 3. Build chronological list of distinct companies that created reports/orders on that day
        $dailyCompanyMap = []; // [company_id => sequence_number]

        // Find all existing records on that date with format PCSL-YYMMDD-XXXXX
        $existingCerts = StandardCertificate::where('certificate_number', 'like', $pattern)
            ->orWhere('receipt_no', 'like', $pattern)
            ->orderBy('id', 'asc')
            ->get(['company_id', 'certificate_number', 'receipt_no']);

        foreach ($existingCerts as $cert) {
            $str = $cert->certificate_number ?: $cert->receipt_no;
            if (preg_match('/^PCSL-' . $yymmdd . '-(\d{5})/', $str, $m)) {
                $cId = (int)$cert->company_id;
                $seq = (int)$m[1];
                if ($cId && !isset($dailyCompanyMap[$cId])) {
                    $dailyCompanyMap[$cId] = $seq;
                }
            }
        }

        $existingOrders = Order::whereDate('order_date', $dateString)
            ->orWhere('receipt_no', 'like', $pattern)
            ->orWhere('certificate_number', 'like', $pattern)
            ->orderBy('id', 'asc')
            ->get(['id', 'company_id', 'receipt_no', 'certificate_number']);

        foreach ($existingOrders as $ord) {
            $str = $ord->receipt_no ?: $ord->certificate_number;
            $cId = (int)$ord->company_id;
            if ($str && preg_match('/^PCSL-' . $yymmdd . '-(\d{5})/', $str, $m)) {
                $seq = (int)$m[1];
                if ($cId && !isset($dailyCompanyMap[$cId])) {
                    $dailyCompanyMap[$cId] = $seq;
                }
            } elseif ($cId && !isset($dailyCompanyMap[$cId])) {
                // Assign next available sequence
                $maxSeq = empty($dailyCompanyMap) ? 0 : max($dailyCompanyMap);
                $dailyCompanyMap[$cId] = $maxSeq + 1;
            }
        }

        // Check if company is already mapped
        if (isset($dailyCompanyMap[$companyId])) {
            $seqNumber = $dailyCompanyMap[$companyId];
        } else {
            // New company starting reports on this day
            $maxSeq = empty($dailyCompanyMap) ? 0 : max($dailyCompanyMap);
            $seqNumber = $maxSeq + 1;
        }

        $seq5 = str_pad($seqNumber, 5, '0', STR_PAD_LEFT);
        return "PCSL-{$yymmdd}-{$seq5}";
    }

    /**
     * Generate next Certificate Number format: PCSL-YYMMDD-XXXXX-YYYY
     *
     * Part 1: PCSL (fixed)
     * Part 2: YYMMDD (Date from order or today)
     * Part 3: XXXXX (5 digits: 1-based daily sequence of company on that day)
     * Part 4: YYYY (4 digits: auto-incrementing sequence for this company's reports on that day: 0001, 0002...)
     *
     * @param int|string $companyId
     * @param string|Carbon|null $orderDate
     * @param int|null $orderId
     * @param int|null $taskId
     * @return array
     */
    public static function generateNextCertificateNumber($companyId, $orderDate = null, $orderId = null, $taskId = null)
    {
        $receiptNo = self::generateReceiptNumber($companyId, $orderDate, $orderId, $taskId);

        // Prefix for certificates of this receipt: PCSL-YYMMDD-XXXXX-
        $prefix = $receiptNo . '-';

        // Check standard_certificates
        $existingCerts = StandardCertificate::where('certificate_number', 'like', "{$prefix}%")
            ->pluck('certificate_number')
            ->toArray();

        // Check tasks
        $existingTasks = Task::where('certificate_number', 'like', "{$prefix}%")
            ->pluck('certificate_number')
            ->toArray();

        // Check orders
        $existingOrders = Order::where('certificate_number', 'like', "{$prefix}%")
            ->pluck('certificate_number')
            ->toArray();

        $allCerts = array_unique(array_merge($existingCerts, $existingTasks, $existingOrders));

        $maxSeq = 0;
        foreach ($allCerts as $certNum) {
            if (preg_match('/-(\d{4})$/', trim($certNum), $matches)) {
                $num = (int)$matches[1];
                if ($num > $maxSeq) {
                    $maxSeq = $num;
                }
            }
        }

        $nextSeq = $maxSeq + 1;
        $seq4 = str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
        $certificateNumber = "{$receiptNo}-{$seq4}";

        return [
            'receipt_no' => $receiptNo,
            'certificate_number' => $certificateNumber,
            'suffix' => $seq4,
            'prefix' => $prefix,
        ];
    }

    /**
     * Automatically update / overwrite the certificate_number on the associated Task and Order
     * whenever a Certificate Number is generated.
     *
     * @param string $certificateNumber
     * @param string|null $receiptNo
     * @param int|null $orderId
     */
    public static function syncCertificateNumberToTaskAndOrder($certificateNumber, $receiptNo = null, $orderId = null, $taskId = null)
    {
        if (empty($certificateNumber)) {
            return;
        }

        $userId = auth()->check() ? auth()->id() : 1;

        // 1. Update Task linked by taskId or order_id
        if ($taskId) {
            $task = Task::find($taskId);
            if ($task) {
                $oldStatus = $task->current_status;
                $task->update([
                    'certificate_number' => $certificateNumber,
                    'receipt_no' => $receiptNo ?: $task->receipt_no,
                    'current_status' => 'completed',
                    'completed_at' => now(),
                ]);
                $task->logActivity('completed', $userId, $oldStatus, 'completed', 'Certificate generated: ' . $certificateNumber);

                if (!$orderId && $task->order_id) {
                    $orderId = $task->order_id;
                }
            }
        } elseif ($orderId) {
            $tasks = Task::where('order_id', $orderId)->get();
            foreach ($tasks as $task) {
                $oldStatus = $task->current_status;
                $task->update([
                    'certificate_number' => $certificateNumber,
                    'receipt_no' => $receiptNo ?: $task->receipt_no,
                    'current_status' => 'completed',
                    'completed_at' => now(),
                ]);
                $task->logActivity('completed', $userId, $oldStatus, 'completed', 'Certificate generated: ' . $certificateNumber);
            }
        }

        // 2. Update Order linked by order_id
        if ($orderId) {
            Order::where('id', $orderId)->update([
                'certificate_number' => $certificateNumber,
                'receipt_no' => $receiptNo,
                'work_status' => 'completed',
                'completed_at' => now(),
            ]);
        }
    }
}

