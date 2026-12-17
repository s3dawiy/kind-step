<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('children', function (Blueprint $table) {
            $table->string('rejection_reason')->nullable()->after('is_approved_by_doctor');
            $table->enum('payment_status', ['unpaid', 'paid', 'partial'])->default('unpaid')->after('rejection_reason');
            $table->decimal('money_paid', 8, 2)->default(0)->after('payment_status');
            $table->timestamp('access_expiry')->nullable()->after('money_paid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('children', function (Blueprint $table) {
            $table->dropColumn(['rejection_reason', 'payment_status', 'money_paid', 'access_expiry']);
        });
    }
};
