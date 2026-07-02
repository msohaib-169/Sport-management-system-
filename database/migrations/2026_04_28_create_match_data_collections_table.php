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
        Schema::create('match_data_collections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('team1_name');
            $table->string('team2_name');
            $table->integer('winner_id'); // 1 or 2
            $table->date('event_date');
            $table->string('sport');
            
            // Team 1 Parameters
            $table->decimal('team1_win_rate', 5, 2);
            $table->decimal('team1_recent_performance', 5, 2);
            $table->decimal('team1_avg_player_strength', 5, 2);
            $table->decimal('team1_consistency_score', 5, 2);
            
            // Team 2 Parameters
            $table->decimal('team2_win_rate', 5, 2);
            $table->decimal('team2_recent_performance', 5, 2);
            $table->decimal('team2_avg_player_strength', 5, 2);
            $table->decimal('team2_consistency_score', 5, 2);
            
            $table->timestamps();
            
            // Indexes
            $table->index('event_id');
            $table->index(['team1_name', 'team2_name', 'event_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match_data_collections');
    }
};
