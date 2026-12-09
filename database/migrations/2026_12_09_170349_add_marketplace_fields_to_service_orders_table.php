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
        Schema::table('service_orders', function (Blueprint $table) {
            $table->foreignId('listing_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('freelancer_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->text('service_description')->nullable();
            $table->unsignedSmallInteger('delivery_days')->nullable();
            $table->string('work_status')->default('in_progress')->index();
            $table->string('payout_status')->default('held');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('listing_id');
            $table->dropConstrainedForeignId('freelancer_id');
            $table->dropIndex(['work_status']);
            $table->dropColumn(['service_description', 'delivery_days', 'work_status', 'payout_status']);
        });
    }
};
