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
        Schema::create('pricing_orders', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('pricing_plan_id')
                ->nullable()
                ->constrained('pricing_plans')
                ->nullOnDelete();
            $table->string('plan_title');
            $table->string('sub_category_title')->nullable();
            $table->string('category_title')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->string('price_suffix')->nullable();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('company')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('pin_code')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing_orders');
    }
};
