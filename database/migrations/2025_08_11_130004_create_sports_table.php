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
        Schema::create('sports', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['team', 'individual'])->default('team');
            $table->text('description')->nullable();
            $table->text('rules')->nullable();
            $table->text('equipment_needed')->nullable();
            $table->integer('max_players')->default(11);
            $table->integer('min_players')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sports');
    }
};
