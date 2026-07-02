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
        if (Schema::hasColumn('events', 'max_participants')) {
            Schema::table('events', function (Blueprint $table) {
                $table->dropColumn('max_participants');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasColumn('events', 'max_participants')) {
            Schema::table('events', function (Blueprint $table) {
                $table->integer('max_participants')->default(0);
            });
        }
    }
};