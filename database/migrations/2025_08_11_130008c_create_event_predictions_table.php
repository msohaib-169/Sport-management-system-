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
        Schema::create('event_predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->unique()->constrained()->onDelete('cascade');
            $table->decimal('team1_win_probability', 3, 2)->default(0.5);
            $table->decimal('team2_win_probability', 3, 2)->default(0.5);
            $table->integer('predicted_winner')->default(1); // 1 for team1, 2 for team2
            $table->decimal('confidence_score', 3, 2)->default(0.5);
            $table->string('model_version')->default('1.0');
            $table->text('notes')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('event_id');
            $table->index('predicted_winner');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_predictions');
    }
};
