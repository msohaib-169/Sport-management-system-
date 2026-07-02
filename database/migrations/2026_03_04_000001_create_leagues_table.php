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
        Schema::create('leagues', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('sport_id')->constrained('sports')->onDelete('cascade');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->integer('max_teams')->nullable();
            $table->string('season')->nullable();
            $table->text('rules')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        // Add league_id to teams table
        Schema::table('teams', function (Blueprint $table) {
            $table->foreignId('league_id')->nullable()->constrained('leagues')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropForeignIdFor('App\Models\League');
        });
        
        Schema::dropIfExists('leagues');
    }
};
