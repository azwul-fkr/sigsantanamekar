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
        Schema::create('tourism_destinations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('slug', 150)->unique();
            $table->string('destination_name', 200);
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->string('featured_image', 255)->nullable();
            $table->string('category', 100)->nullable();
            $table->foreignUuid('hamlet_id')->nullable()->constrained('hamlets')->nullOnDelete();
            
            $table->enum('status', ['draft', 'review', 'published', 'archived'])->index();
            $table->enum('operational_status', ['open', 'limited_access', 'maintenance', 'weather_warning', 'closed'])->index();
            
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->text('address')->nullable();
            $table->string('opening_hours', 255)->nullable();
            $table->decimal('ticket_price', 12, 2)->default(0);
            $table->integer('capacity_limit')->default(0);
            $table->json('facilities')->nullable();
            
            $table->timestamp('published_at')->nullable();
            
            // SEO Metadata
            $table->string('meta_title', 255)->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('canonical_url', 255)->nullable();
            $table->string('og_title', 255)->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image', 255)->nullable();
            $table->string('robots', 50)->default('index,follow');
            
            // Audit Trails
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
        Schema::dropIfExists('tourism_destinations');
    }
};
