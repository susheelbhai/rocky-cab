<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cab_booking_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 10);
            $table->foreignId('pickup_city_id')->constrained('cab_cities')->restrictOnDelete();
            $table->foreignId('drop_city_id')->constrained('cab_cities')->restrictOnDelete();
            $table->foreignId('cab_route_id')->nullable()->constrained('cab_routes')->nullOnDelete();
            $table->foreignId('vehicle_id')->nullable()->constrained('cab_vehicles')->nullOnDelete();
            $table->string('trip_type');
            $table->date('travel_date');
            $table->string('travel_time', 5);
            $table->text('message')->nullable();
            $table->string('status')->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cab_booking_enquiries');
    }
};
