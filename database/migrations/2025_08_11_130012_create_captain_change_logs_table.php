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
        Schema::create('captain_change_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained('teams')->onDelete('cascade');
            $table->foreignId('previous_captain_id')->nullable()->constrained('students')->onDelete('set null');
            $table->foreignId('new_captain_id')->nullable()->constrained('students')->onDelete('set null');
            $table->foreignId('changed_by')->constrained('admins')->onDelete('cascade');
            $table->enum('action', ['captain_assigned', 'captain_changed', 'captain_removed']);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('captain_change_logs');
    }
};