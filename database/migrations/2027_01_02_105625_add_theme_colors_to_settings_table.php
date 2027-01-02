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
        Schema::table('settings', function (Blueprint $table) {
            $table->string('color_primary', 20)->nullable()->default('#042641');
            $table->string('color_secondary', 20)->nullable()->default('#031b2e');
            $table->string('color_surface', 20)->nullable()->default('#073357');
            $table->string('color_accent', 20)->nullable()->default('#f5a337');
            $table->string('color_accent_secondary', 20)->nullable()->default('#ed9c39');
            $table->string('color_highlight', 20)->nullable()->default('#d22f49');
            $table->string('color_light_bg', 20)->nullable()->default('#f6f7f9');
            $table->string('color_light_text', 20)->nullable()->default('#042641');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'color_primary',
                'color_secondary',
                'color_surface',
                'color_accent',
                'color_accent_secondary',
                'color_highlight',
                'color_light_bg',
                'color_light_text',
            ]);
        });
    }
};
