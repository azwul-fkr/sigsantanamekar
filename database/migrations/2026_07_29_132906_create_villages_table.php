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
        Schema::create('villages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug', 150)->unique();
            $table->string('village_name', 200);
            $table->string('village_head', 150)->nullable();
            $table->text('address')->nullable();
            $table->string('district', 150)->nullable();
            $table->string('regency', 150)->nullable();
            $table->string('province', 150)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->decimal('area_km2', 10, 2)->nullable();
            $table->integer('population')->nullable();
            $table->longText('description')->nullable();
            $table->text('vision')->nullable();
            $table->json('mission')->nullable();
            $table->string('featured_image', 255)->nullable();
            
            $table->enum('status', ['draft', 'review', 'published', 'archived'])->index();
            $table->timestamp('published_at')->nullable();
            
            $table->string('meta_title', 255)->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('canonical_url', 255)->nullable();
            $table->string('og_title', 255)->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image', 255)->nullable();
            $table->string('robots', 50)->default('index,follow');
            
            $table->foreignUuid('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('updated_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('villages');
    }
};
