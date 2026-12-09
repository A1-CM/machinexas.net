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
        Schema::table('financial_entries', function (Blueprint $table) {
            $table->foreignId('savings_goal_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->index(['user_id', 'savings_goal_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('financial_entries', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'savings_goal_id']);
            $table->dropConstrainedForeignId('savings_goal_id');
        });
    }
};
