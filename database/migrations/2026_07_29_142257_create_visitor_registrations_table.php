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
        Schema::create('visitor_registrations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('tourism_destination_id')->constrained()->restrictOnDelete();
            
            $table->string('registration_no', 50)->unique();
            $table->string('visitor_name', 150);
            $table->string('nik', 20);
            $table->string('visitor_phone', 30);
            $table->string('visitor_email', 150)->nullable();
            $table->string('gender', 15);
            $table->string('origin', 150);
            $table->text('notes')->nullable();
            
            $table->integer('number_of_people')->default(1);
            $table->date('visit_date');
            
            $table->enum('status', ['pending', 'approved', 'rejected', 'expired'])->default('pending')->index();
            $table->string('qr_code', 255)->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitor_registrations');
    }
};
