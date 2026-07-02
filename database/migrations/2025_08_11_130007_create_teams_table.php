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
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->nullable();
            $table->foreignId('sport_id')->constrained('sports')->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('students')->onDelete('set null');
            $table->enum('team_type', ['individual', 'team'])->nullable()->comment('Type of team: individual (1 vs 1) or team (team vs team)');
            $table->string('name');
            $table->foreignId('captain_id')->nullable()->constrained('students')->onDelete('set null');
            $table->foreignId('vice_captain_id')->nullable()->constrained('students')->onDelete('set null');
            $table->integer('max_players')->default(11);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
