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
        Schema::create('sport_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('sport_id')->constrained('sports')->onDelete('cascade');
            $table->enum('sport_type', ['individual', 'team']); // Type of sport
            
            // Individual sport fields
            $table->text('individual_details')->nullable(); // JSON field for individual sport details
            
            // Team sport fields
            $table->string('team_name')->nullable();
            $table->foreignId('captain_id')->nullable()->constrained('students')->onDelete('set null');
            $table->text('team_members')->nullable(); // JSON field for team member details
            
            // Registration status
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable();
            
            $table->timestamps();
            
            // Prevent duplicate registrations
            $table->unique(['student_id', 'sport_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sport_registrations');
    }
};