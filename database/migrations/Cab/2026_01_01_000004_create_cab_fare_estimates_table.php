<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cab_fare_estimates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cab_route_id')->constrained('cab_routes')->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained('cab_vehicles')->cascadeOnDelete();
            $table->unsignedInteger('amount');
            $table->timestamps();

            $table->unique(['cab_route_id', 'vehicle_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cab_fare_estimates');
    }
};
