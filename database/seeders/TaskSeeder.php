<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        // Get companies and users
        $companies = Company::all();
        $adminUsers = User::where('role', 'admin')->get();
        $assignableUsers = User::whereIn('role', ['agent', 'user'])->get();

        if ($companies->isEmpty()) {
            $this->command->warn('No companies found. Please run CompanySeeder first.');
            return;
        }

        // Task templates with realistic data
        $taskTemplates = [
            [
                'task_name' => 'Calibration Service',
                'order_name' => 'Annual Equipment Calibration',
                'payment_status' => 'paid',
                'current_status' => 'completed',
                'description' => 'Complete calibration of all measuring instruments as per ISO standards.',
            ],
            [
                'task_name' => 'Maintenance Check',
                'order_name' => 'Quarterly Maintenance',
                'payment_status' => 'partial_paid',
                'current_status' => 'ongoing',
                'description' => 'Routine maintenance check for all machinery and equipment.',
            ],
            [
                'task_name' => 'Quality Inspection',
                'order_name' => 'Quality Control Audit',
                'payment_status' => 'due',
                'current_status' => 'open',
                'description' => 'Inspection of products for quality assurance.',
            ],
            [
                'task_name' => 'Installation Service',
                'order_name' => 'New Equipment Installation',
                'payment_status' => 'unpaid',
                'current_status' => 'ongoing',
                'description' => 'Installation and setup of new machinery at client site.',
            ],
            [
                'task_name' => 'Training Session',
                'order_name' => 'Staff Training Program',
                'payment_status' => 'paid',
                'current_status' => 'completed',
                'description' => 'Training session for staff on new equipment operation.',
            ],
            [
                'task_name' => 'Repair Service',
                'order_name' => 'Emergency Repair',
                'payment_status' => 'partial_paid',
                'current_status' => 'ongoing',
                'description' => 'Emergency repair of faulty equipment.',
            ],
            [
                'task_name' => 'Documentation Update',
                'order_name' => 'Technical Documentation',
                'payment_status' => 'due',
                'current_status' => 'open',
                'description' => 'Update and revision of technical documentation.',
            ],
            [
                'task_name' => 'Site Visit',
                'order_name' => 'Client Site Visit',
                'payment_status' => 'paid',
                'current_status' => 'completed',
                'description' => 'On-site visit for client consultation.',
            ],
            [
                'task_name' => 'Report Generation',
                'order_name' => 'Monthly Report',
                'payment_status' => 'unpaid',
                'current_status' => 'ongoing',
                'description' => 'Generation of monthly performance reports.',
            ],
            [
                'task_name' => 'Software Update',
                'order_name' => 'System Upgrade',
                'payment_status' => 'partial_paid',
                'current_status' => 'ongoing',
                'description' => 'Software update and system upgrade.',
            ],
        ];

        // Create tasks for each company
        foreach ($companies as $company) {
            // Generate 5-15 tasks per company
            $numTasks = rand(5, 15);

            for ($i = 1; $i <= $numTasks; $i++) {
                $template = $taskTemplates[array_rand($taskTemplates)];

                $totalPayment = rand(1000, 50000);
                $initialPayment = rand(0, $totalPayment);

                // Determine payment status based on payment amounts
                if ($initialPayment == 0) {
                    $paymentStatus = 'unpaid';
                } elseif ($initialPayment >= $totalPayment) {
                    $paymentStatus = 'paid';
                } elseif ($initialPayment > 0 && $initialPayment < $totalPayment) {
                    $paymentStatus = 'partial_paid';
                } else {
                    $paymentStatus = 'due';
                }

                // Generate dates
                $createdDate = Carbon::now()->subDays(rand(1, 180));
                $dueDate = Carbon::parse($createdDate)->addDays(rand(7, 90));
                $completedAt = null;

                // Set completion date if task is completed
                $statuses = ['open', 'ongoing', 'closed_by_owner', 'completed_without_payment', 'completed'];
                $currentStatus = $template['current_status'];

                if (in_array($currentStatus, ['completed', 'closed_by_owner', 'completed_without_payment'])) {
                    $completedAt = Carbon::parse($dueDate)->addDays(rand(1, 30));
                }

                Task::create([
                    'task_name' => $template['task_name'] . ' - ' . $company->name,
                    'order_number' => 'ORD-' . str_pad($company->id, 3, '0', STR_PAD_LEFT) . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'order_name' => $template['order_name'],
                    'company_id' => $company->id,
                    'assigned_to' => $assignableUsers->isNotEmpty() ? $assignableUsers->random()->id : null,
                    'assigned_by' => $adminUsers->isNotEmpty() ? $adminUsers->random()->id : null,
                    'payment_status' => $paymentStatus,
                    'total_payment' => $totalPayment,
                    'initial_payment' => $initialPayment,
                    'current_status' => $currentStatus,
                    'due_date' => $dueDate,
                    'completed_at' => $completedAt,
                    'description' => $template['description'] . " for " . $company->name,
                    'created_at' => $createdDate,
                    'updated_at' => Carbon::parse($createdDate)->addDays(rand(1, 30)),
                ]);
            }
        }

        // Create additional random tasks using factory
        Task::factory()->count(50)->create();

        $this->command->info('Tasks seeded successfully!');
        $this->command->info('Total tasks: ' . Task::count());
    }
}
