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
        if (!Schema::hasTable('schedules')) {
            Schema::create('schedules', function (Blueprint $table) {
                $table->id();
                $table->foreignId('event_id')->unique()->constrained()->onDelete('cascade');
                $table->foreignId('venue_id')->nullable()->constrained()->onDelete('set null');
                $table->dateTime('scheduled_date');
                $table->time('scheduled_time')->nullable();
                $table->integer('duration_minutes')->default(120);
                $table->decimal('confidence_score', 3, 2)->default(0.5);
                $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])->default('pending');
                $table->text('notes')->nullable();
                $table->timestamps();

                // Indexes
                $table->index('event_id');
                $table->index('venue_id');
                $table->index('scheduled_date');
                $table->index('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
