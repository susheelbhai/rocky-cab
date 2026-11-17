<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cab_routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pickup_city_id')->constrained('cab_cities')->restrictOnDelete();
            $table->foreignId('drop_city_id')->constrained('cab_cities')->restrictOnDelete();
            $table->string('slug')->unique();
            $table->unsignedSmallInteger('distance_km');
            $table->unsignedSmallInteger('duration_minutes');
            $table->unsignedInteger('starting_fare');
            $table->longText('description');
            $table->longText('travel_tips')->nullable();
            $table->boolean('is_featured')->default(0);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(1);
            $table->timestamps();

            $table->unique(['pickup_city_id', 'drop_city_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cab_routes');
    }
};
