<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::all();

        // Payment statuses
        $paymentStatuses = ['pending', 'paid', 'partial', 'not_paid'];

        // Work statuses
        $workStatuses = ['ongoing', 'completed', 'not_paid', 'closed'];

        // Order number prefixes
        $prefixes = ['ORD', 'INV', 'PO', 'SO', 'WO'];

        foreach ($companies as $index => $company) {
            // Generate 5-15 orders per company
            $numOrders = rand(5, 15);

            for ($i = 1; $i <= $numOrders; $i++) {
                $totalOrder = rand(1, 100);
                $completedOrder = rand(0, $totalOrder);
                $ongoingOrder = $totalOrder - $completedOrder;

                $totalAmount = rand(1000, 500000);
                $paidAmount = rand(0, $totalAmount);

                // Determine payment status based on paid amount
                if ($paidAmount == 0) {
                    $paymentStatus = 'not_paid';
                } elseif ($paidAmount >= $totalAmount) {
                    $paymentStatus = 'paid';
                } elseif ($paidAmount > 0 && $paidAmount < $totalAmount) {
                    $paymentStatus = 'partial';
                } else {
                    $paymentStatus = 'pending';
                }

                // Determine work status
                if ($completedOrder == $totalOrder && $totalOrder > 0) {
                    $workStatus = 'completed';
                } elseif ($completedOrder == 0 && $totalOrder > 0) {
                    $workStatus = 'ongoing';
                } else {
                    $workStatus = $workStatuses[array_rand($workStatuses)];
                }

                // Generate dates as strings
                $orderDate = fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d');
                $dueDate = fake()->dateTimeBetween($orderDate, '+3 months')->format('Y-m-d');
                $calibratedAt = rand(0, 1) ? fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d') : null;

                Order::create([
                    'company_id' => $company->id,
                    'order_number' => $prefixes[array_rand($prefixes)] . '-' . str_pad($company->id, 3, '0', STR_PAD_LEFT) . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'total_order' => $totalOrder,
                    'completed_order' => $completedOrder,
                    'ongoing_order' => $ongoingOrder,
                    'payment_status' => $paymentStatus,
                    'work_status' => $workStatus,
                    'calibrated_at' => $calibratedAt,
                    'last_calibration_date' => $calibratedAt,
                    'next_calibration_date' => $calibratedAt ? date('Y-m-d', strtotime($calibratedAt . ' +1 year')) : null,
                    'order_date' => $orderDate,
                    'due_date' => $dueDate,
                    'completed_at' => $workStatus == 'completed' ? fake()->dateTimeBetween($orderDate, 'now')->format('Y-m-d') : null,
                    'closed_at' => $workStatus == 'closed' ? fake()->dateTimeBetween($orderDate, 'now')->format('Y-m-d') : null,
                    'total_amount' => $totalAmount,
                    'paid_amount' => $paidAmount,
                    'description' => fake()->optional(0.7)->sentence(),
                    'calibration_notes' => $calibratedAt ? fake()->optional(0.5)->sentence() : null,
                    'certificate_number' => $calibratedAt ? 'CERT-' . strtoupper(fake()->bothify('???-#####')) : null,
                    'created_at' => fake()->dateTimeBetween('-1 year', 'now'),
                    'updated_at' => fake()->dateTimeBetween('-6 months', 'now'),
                ]);
            }
        }
    }
}
