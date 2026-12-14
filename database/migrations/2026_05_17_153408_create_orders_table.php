<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->onDelete('cascade');
            $table->string('order_number')->unique();

            // Order quantities
            $table->integer('total_order')->default(0);
            $table->integer('completed_order')->default(0);
            $table->integer('ongoing_order')->default(0);

            // Payment status
            $table->enum('payment_status', ['pending', 'paid', 'partial', 'not_paid'])->default('pending');

            // Work status
            $table->enum('work_status', ['ongoing', 'completed', 'not_paid', 'closed'])->default('ongoing');

            // Calibration dates
            $table->date('calibrated_at')->nullable();
            $table->date('last_calibration_date')->nullable();
            $table->date('next_calibration_date')->nullable();

            // Order dates
            $table->date('order_date')->nullable();
            $table->date('due_date')->nullable();
            $table->date('completed_at')->nullable();
            $table->date('closed_at')->nullable();

            // Amounts
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->decimal('paid_amount', 10, 2)->default(0);

            // Additional info
            $table->text('description')->nullable();
            $table->text('calibration_notes')->nullable();
            $table->string('certificate_number')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
