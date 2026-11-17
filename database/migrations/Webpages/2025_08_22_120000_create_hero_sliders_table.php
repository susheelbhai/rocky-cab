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
        Schema::create('hero_sliders', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            // Content
            $table->string('badge_text')->nullable();
            $table->string('heading')->nullable();
            $table->text('description')->nullable();

            // Colors (with defaults)
            $table->string('heading_color')->default('#1e293b');
            $table->string('description_color')->default('#475569');
            $table->string('badge_color')->default('#3b82f6');
            $table->string('badge_bg_color')->default('#eff6ff');

            // Button 1
            $table->string('button1_text')->nullable();
            $table->string('button1_url')->nullable();
            $table->string('button1_style')->default('filled');
            $table->string('button1_target')->default('_self');

            // Button 2
            $table->string('button2_text')->nullable();
            $table->string('button2_url')->nullable();
            $table->string('button2_style')->default('outline');
            $table->string('button2_target')->default('_self');

            // Text positioning
            $table->string('text_position_x')->default('left');
            $table->string('text_position_y')->default('center');
            $table->string('text_width')->default('50');
            $table->string('text_offset_x')->nullable();
            $table->string('text_offset_y')->nullable();
            $table->string('text_alignment')->default('left');

            // Button positioning
            $table->string('buttons_position')->default('below_text');
            $table->string('buttons_offset_x')->nullable();
            $table->string('buttons_offset_y')->nullable();

            // Foreground image positioning
            $table->string('foreground_position_x')->default('right');
            $table->string('foreground_position_y')->default('center');
            $table->string('foreground_width')->default('40');
            $table->string('foreground_offset_x')->nullable();
            $table->string('foreground_offset_y')->nullable();

            // Overlay
            $table->string('overlay_color')->nullable();
            $table->integer('overlay_opacity')->default(0);

            // Features (bottom badges)
            $table->json('features_json')->nullable();

            // Meta
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_sliders');
    }
};
