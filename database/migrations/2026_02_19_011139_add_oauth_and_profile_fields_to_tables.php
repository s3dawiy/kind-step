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
        Schema::table('users', function (Blueprint $table) {
            $table->string('google_id')->nullable()->unique()->after('email');
            $table->string('phone')->nullable()->after('google_id');
            $table->string('password')->nullable()->change(); // Password can be null for Google users
        });

        Schema::table('doctor_profiles', function (Blueprint $table) {
            $table->integer('experience_years')->default(0)->after('specialization');
            $table->decimal('price', 8, 2)->default(0)->after('experience_years');
        });

        Schema::table('children', function (Blueprint $table) {
            $table->boolean('is_approved_by_doctor')->default(false)->after('birth_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['google_id', 'phone']);
            $table->string('password')->nullable(false)->change();
        });

        Schema::table('doctor_profiles', function (Blueprint $table) {
            $table->dropColumn(['experience_years', 'price']);
        });

        Schema::table('children', function (Blueprint $table) {
            $table->dropColumn('is_approved_by_doctor');
        });
    }
};
