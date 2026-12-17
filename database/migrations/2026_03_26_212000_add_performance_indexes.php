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
        // Index on children.doctor_id
        Schema::table('children', function (Blueprint $table) {
            $table->index('doctor_id', 'idx_children_doctor_id');
            $table->index('parent_id', 'idx_children_parent_id');
            $table->index('payment_status', 'idx_children_payment_status');
        });

        // Composite index on activity_logs(child_id, completed_at)
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->index(['child_id', 'completed_at'], 'idx_activity_logs_child_completed');
        });

        // Unique constraint on child_rewards(child_id, reward_id)
        Schema::table('child_rewards', function (Blueprint $table) {
            $table->unique(['child_id', 'reward_id'], 'uq_child_rewards_child_reward');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('children', function (Blueprint $table) {
            $table->dropIndex('idx_children_doctor_id');
            $table->dropIndex('idx_children_parent_id');
            $table->dropIndex('idx_children_payment_status');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex('idx_activity_logs_child_completed');
        });

        Schema::table('child_rewards', function (Blueprint $table) {
            $table->dropUnique('uq_child_rewards_child_reward');
        });
    }
};
