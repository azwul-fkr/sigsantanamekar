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
        Schema::create('map_layers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('layer_name', 150);
            $table->enum('layer_type', ['marker', 'polygon', 'polyline'])->index();
            $table->longText('geojson_data')->nullable();
            $table->text('description')->nullable();
            $table->string('color_code', 20)->nullable();
            $table->boolean('is_active')->default(true)->index();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('map_layers');
    }
};
