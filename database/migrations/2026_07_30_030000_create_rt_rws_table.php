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
        Schema::create('rt_rws', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('hamlet_id')->constrained('hamlets')->cascadeOnDelete();
            $table->string('rt_number', 10);
            $table->string('rw_number', 10);
            $table->string('head_name', 150)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rt_rws');
    }
};
