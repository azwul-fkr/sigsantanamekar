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
        Schema::create('destination_galleries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tourism_destination_id')->constrained()->cascadeOnDelete();
            
            $table->string('image_path', 255);
            $table->string('caption', 255)->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->integer('order')->default(0);
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destination_galleries');
    }
};
