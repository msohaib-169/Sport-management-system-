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
        // Table already exists, just mark migration as completed
        if (!Schema::hasTable('events')) {
            Schema::create('events', function (Blueprint $table) {
                $table->id();
                $table->foreignId('sport_id')->constrained()->onDelete('cascade');
                $table->foreignId('team1_id')->nullable()->constrained('teams')->onDelete('set null');
                $table->foreignId('team2_id')->nullable()->constrained('teams')->onDelete('set null');
                $table->foreignId('admin_id')->nullable()->constrained('admins')->onDelete('set null');
                $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
                $table->string('title');
                $table->text('description')->nullable();
                $table->enum('status', ['pending', 'confirmed', 'ongoing', 'completed', 'cancelled'])->default('pending');
                $table->integer('max_participants')->nullable();
                $table->timestamps();

                // Indexes
                $table->index('sport_id');
                $table->index('team1_id');
                $table->index('team2_id');
                $table->index('status');
                $table->index('created_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
