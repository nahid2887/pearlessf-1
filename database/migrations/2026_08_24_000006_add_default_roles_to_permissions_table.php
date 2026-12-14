<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            // Comma-separated roles that have this permission by default
            // e.g. 'admin' or 'admin,agent'
            $table->string('default_roles')->default('admin')->after('route_group');
        });
    }

    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropColumn('default_roles');
        });
    }
};
