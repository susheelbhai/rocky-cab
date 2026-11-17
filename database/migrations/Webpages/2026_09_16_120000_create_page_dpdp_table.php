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
        Schema::create('page_dpdp', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->boolean('is_active')->default(true);
            $table->string('title')->nullable();
            $table->longText('description')->nullable();
            $table->string('data_fiduciary_name')->nullable();
            $table->string('grievance_email')->nullable();
            $table->string('accept_label')->nullable();
            $table->string('reject_label')->nullable();
            $table->string('manage_label')->nullable();
            $table->string('save_label')->nullable();
            $table->string('privacy_url')->nullable();
            $table->unsignedSmallInteger('cookie_expiry_days')->default(365);
            $table->json('purposes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_dpdp');
    }
};
