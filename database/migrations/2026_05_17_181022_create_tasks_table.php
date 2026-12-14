<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('task_name');
            $table->string('order_number')->nullable();
            $table->string('order_name')->nullable();
            $table->foreignId('company_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('assigned_by')->nullable()->constrained('users')->onDelete('set null');

            // Payment fields
            $table->enum('payment_status', ['due', 'paid', 'partial_paid', 'unpaid'])->default('unpaid');
            $table->decimal('total_payment', 12, 2)->default(0);
            $table->decimal('initial_payment', 12, 2)->default(0);
            $table->decimal('payable_amount', 12, 2)->storedAs('total_payment - initial_payment');

            // Task status
            $table->enum('current_status', ['open', 'ongoing', 'closed_by_owner', 'completed_without_payment', 'completed'])->default('open');

            // Dates
            $table->date('due_date')->nullable();
            $table->date('completed_at')->nullable();

            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
