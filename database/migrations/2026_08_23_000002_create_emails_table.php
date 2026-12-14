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
        if (!Schema::hasTable('emails')) {
            Schema::create('emails', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->unsignedBigInteger('company_id')->nullable()->index();
                $table->unsignedBigInteger('certificate_id')->nullable()->index();
                $table->string('to_email');
                $table->string('to_name')->nullable();
                $table->string('from_email')->nullable();
                $table->string('from_name')->nullable();
                $table->string('subject');
                $table->longText('body')->nullable();
                $table->enum('folder', ['inbox', 'sent', 'draft', 'spam', 'trash'])->default('inbox')->index();
                $table->string('label')->nullable()->index();
                $table->boolean('is_read')->default(false);
                $table->boolean('is_starred')->default(false);
                $table->json('attachments')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emails');
    }
};
