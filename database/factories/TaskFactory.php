<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    protected $model = \App\Models\Task::class;

    public function definition(): array
    {
        $paymentStatuses = ['due', 'paid', 'partial_paid', 'unpaid'];
        $statuses = ['open', 'ongoing', 'closed_by_owner', 'completed_without_payment', 'completed'];

        $totalPayment = fake()->randomFloat(2, 500, 50000);
        $initialPayment = fake()->randomFloat(2, 0, $totalPayment);

        return [
            'task_name' => fake()->sentence(3),
            'order_number' => 'ORD-' . fake()->unique()->numerify('#####'),
            'order_name' => fake()->words(3, true),
            'company_id' => Company::inRandomOrder()->first()?->id,
            'assigned_to' => User::whereIn('role', ['agent', 'user'])->inRandomOrder()->first()?->id,
            'assigned_by' => User::where('role', 'admin')->inRandomOrder()->first()?->id,
            'payment_status' => fake()->randomElement($paymentStatuses),
            'total_payment' => $totalPayment,
            'initial_payment' => $initialPayment,
            'current_status' => fake()->randomElement($statuses),
            'due_date' => fake()->dateTimeBetween('-1 month', '+2 months'),
            'completed_at' => null,
            'description' => fake()->optional(0.7)->paragraph(),
            'created_at' => fake()->dateTimeBetween('-6 months', 'now'),
            'updated_at' => fake()->dateTimeBetween('-3 months', 'now'),
        ];
    }
}
