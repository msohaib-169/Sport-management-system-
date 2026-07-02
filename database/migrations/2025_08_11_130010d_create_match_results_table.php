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
        Schema::create('match_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->unique()->constrained()->onDelete('cascade');
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->foreignId('venue_id')->nullable()->constrained()->onDelete('set null');
            
            // Match outcome
            $table->integer('team1_score')->nullable();
            $table->integer('team2_score')->nullable();
            $table->integer('winning_team')->nullable(); // 1 for team1, 2 for team2, null for draw
            $table->enum('result_status', ['draw', 'won', 'cancelled'])->default('won');
            
            // Performance metrics (for ML training)
            $table->decimal('team1_possession', 5, 2)->nullable(); // percentage
            $table->decimal('team1_shots', 3, 0)->nullable();
            $table->decimal('team1_shots_on_target', 3, 0)->nullable();
            $table->decimal('team1_passes', 4, 0)->nullable();
            $table->decimal('team1_pass_accuracy', 5, 2)->nullable(); // percentage
            
            $table->decimal('team2_possession', 5, 2)->nullable();
            $table->decimal('team2_shots', 3, 0)->nullable();
            $table->decimal('team2_shots_on_target', 3, 0)->nullable();
            $table->decimal('team2_passes', 4, 0)->nullable();
            $table->decimal('team2_pass_accuracy', 5, 2)->nullable();
            
            // Additional data
            $table->text('match_summary')->nullable();
            $table->text('notable_events')->nullable();
            $table->integer('spectators_count')->nullable();
            
            // Recording info
            $table->foreignId('recorded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('recorded_at')->nullable();
            
            // Flags
            $table->boolean('sent_to_ml_model')->default(false);
            $table->timestamp('ml_processed_at')->nullable();
            $table->text('ml_feedback')->nullable();
            
            $table->timestamps();

            // Indexes
            $table->index('schedule_id');
            $table->index('event_id');
            $table->index('venue_id');
            $table->index('winning_team');
            $table->index('recorded_at');
            $table->index('sent_to_ml_model');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match_results');
    }
};