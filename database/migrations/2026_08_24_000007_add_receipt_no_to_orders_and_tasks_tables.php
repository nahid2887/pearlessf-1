<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'receipt_no')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('receipt_no', 50)->nullable()->after('order_number');
            });
        }

        if (!Schema::hasColumn('tasks', 'receipt_no')) {
            Schema::table('tasks', function (Blueprint $table) {
                $table->string('receipt_no', 50)->nullable()->after('certificate_number');
            });
        }

        if (!Schema::hasColumn('tasks', 'order_id')) {
            Schema::table('tasks', function (Blueprint $table) {
                $table->unsignedBigInteger('order_id')->nullable()->after('id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'receipt_no')) {
                $table->dropColumn('receipt_no');
            }
        });

        Schema::table('tasks', function (Blueprint $table) {
            if (Schema::hasColumn('tasks', 'receipt_no')) {
                $table->dropColumn('receipt_no');
            }
            if (Schema::hasColumn('tasks', 'order_id')) {
                $table->dropColumn('order_id');
            }
        });
    }
};
