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
        if (Schema::hasTable('emails') && !Schema::hasColumn('emails', 'cc_email')) {
            Schema::table('emails', function (Blueprint $table) {
                $table->text('cc_email')->nullable()->after('to_email');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('emails') && Schema::hasColumn('emails', 'cc_email')) {
            Schema::table('emails', function (Blueprint $table) {
                $table->dropColumn('cc_email');
            });
        }
    }
};
