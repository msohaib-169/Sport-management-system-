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
        Schema::create('player_performance_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->nullable()->constrained('events')->onDelete('cascade');
            $table->foreignId('student_id')->nullable()->constrained('students')->onDelete('cascade');
            $table->integer('player_id');
            $table->string('name');
            $table->integer('team_number'); // 1 or 2
            
            // Player Parameters
            $table->decimal('recent_form_score', 5, 2);
            $table->decimal('career_rating', 5, 2);
            $table->decimal('fitness_score', 5, 2);
            $table->decimal('consistency_score', 5, 2);
            
            $table->timestamps();
            
            // Indexes
            $table->index('event_id');
            $table->index('student_id');
            $table->index('player_id');
            $table->index(['player_id', 'event_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('player_performance_data');
    }
};
