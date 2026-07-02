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
        // Create notification_user pivot table
        Schema::create('notification_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notification_id')->constrained('notifications')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
            
            $table->unique(['notification_id', 'user_id']);
        });

        // Create notification_student pivot table
        Schema::create('notification_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('notification_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            // Ensure each student can only be associated with a notification once
            $table->unique(['notification_id', 'student_id']);
        });

        // Create student_team_memberships table
        Schema::create('student_team_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('team_id')->constrained('teams')->onDelete('cascade');
            $table->enum('role', ['member', 'captain', 'vice_captain', 'manager'])->default('member');
            $table->timestamps();
            
            // Ensure a student can only be in a team once
            $table->unique(['student_id', 'team_id']);
        });

        // Create student_sport_preferences table
        Schema::create('student_sport_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('sport_id')->constrained('sports')->onDelete('cascade');
            $table->timestamps();
            
            // Ensure unique combination of student and sport
            $table->unique(['student_id', 'sport_id']);
        });

        // Create venue_availabilities table
        Schema::create('venue_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venue_id')->constrained('venues')->onDelete('cascade');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->enum('status', ['available', 'booked', 'maintenance'])->default('available');
            $table->timestamps();
            
            $table->unique(['venue_id', 'date', 'start_time', 'end_time']);
        });

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
        Schema::dropIfExists('venue_availabilities');
        Schema::dropIfExists('student_sport_preferences');
        Schema::dropIfExists('student_team_memberships');
        Schema::dropIfExists('notification_student');
        Schema::dropIfExists('notification_user');
    }
};