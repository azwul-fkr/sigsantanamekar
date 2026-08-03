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
        Schema::create('monthly_snapshots', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->string('snapshot_month', 7)->unique(); // Format: YYYY-MM
            $table->integer('total_visitors')->default(0);
            $table->integer('total_views')->default(0);
            $table->json('top_destinations')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_snapshots');
    }
};
