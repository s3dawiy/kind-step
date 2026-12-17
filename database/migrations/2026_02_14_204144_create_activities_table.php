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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['game', 'video', 'quiz']);
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('content_url')->nullable();
            $table->integer('points_reward')->default(10);
            $table->enum('condition_focus', ['OCD', 'ADHD', 'All'])->default('All');
            $table->integer('difficulty_level')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
