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
        if (!Schema::hasColumn('standard_certificates', 'order_id')) {
            Schema::table('standard_certificates', function (Blueprint $table) {
                $table->unsignedBigInteger('order_id')->nullable()->after('company_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('standard_certificates', 'order_id')) {
            Schema::table('standard_certificates', function (Blueprint $table) {
                $table->dropColumn('order_id');
            });
        }
    }
};
