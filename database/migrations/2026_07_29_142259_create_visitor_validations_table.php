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
        Schema::create('visitor_validations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('visitor_registration_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('validated_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            
            $table->text('validation_notes')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitor_validations');
    }
};
