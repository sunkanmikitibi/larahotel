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
        // Food Orders indexes (optimized)
        Schema::table('food_orders', function (Blueprint $table) {
            $table->index(['guest_id', 'status', 'created_at'], 'food_orders_guest_status_created_index');
            $table->index(['guest_id', 'status'], 'food_orders_guest_status_index');
            $table->index('created_at', 'food_orders_created_at_index');
        });

        // Laundry Orders indexes (optimized)
        Schema::table('laundry_orders', function (Blueprint $table) {
            $table->index(['guest_id', 'status', 'created_at'], 'laundry_orders_guest_status_created_index');
            $table->index(['guest_id', 'status'], 'laundry_orders_guest_status_index');
            $table->index('created_at', 'laundry_orders_created_at_index');
        });

        // Housekeeping Tasks indexes (optimized)
        Schema::table('housekeeping_tasks', function (Blueprint $table) {
            $table->index(['room_id', 'assigned_to', 'status'], 'housekeeping_tasks_room_assigned_to_status_index');
            $table->index(['room_id', 'status'], 'housekeeping_tasks_room_status_index');
            $table->index('scheduled_at', 'housekeeping_tasks_scheduled_at_index');
        });

        // Bookings indexes (optimized)
        Schema::table('bookings', function (Blueprint $table) {
            $table->index(['room_id', 'guest_id', 'status'], 'bookings_room_guest_status_index');
            $table->index(['check_in', 'check_out', 'status'], 'bookings_dates_status_index');
            $table->index(['guest_id', 'status'], 'bookings_guest_status_index');
            $table->index('check_in', 'bookings_check_in_index');
            $table->index('check_out', 'bookings_check_out_index');
            $table->index('created_at', 'bookings_created_at_index');
        });

        // Payments indexes (optimized)
        Schema::table('payments', function (Blueprint $table) {
            $table->index(['booking_id', 'status'], 'payments_booking_status_index');
            $table->index('payment_method', 'payments_payment_method_index');
            $table->index('paid_at', 'payments_paid_at_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop all the new indexes
        Schema::table('food_orders', function (Blueprint $table) {
            $table->dropIndex('food_orders_guest_status_created_index');
            $table->dropIndex('food_orders_guest_status_index');
            $table->dropIndex('food_orders_created_at_index');
        });

        Schema::table('laundry_orders', function (Blueprint $table) {
            $table->dropIndex('laundry_orders_guest_status_created_index');
            $table->dropIndex('laundry_orders_guest_status_index');
            $table->dropIndex('laundry_orders_created_at_index');
        });

        Schema::table('housekeeping_tasks', function (Blueprint $table) {
            $table->dropIndex('housekeeping_tasks_room_assigned_to_status_index');
            $table->dropIndex('housekeeping_tasks_room_status_index');
            $table->dropIndex('housekeeping_tasks_scheduled_at_index');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex('bookings_room_guest_status_index');
            $table->dropIndex('bookings_dates_status_index');
            $table->dropIndex('bookings_guest_status_index');
            $table->dropIndex('bookings_check_in_index');
            $table->dropIndex('bookings_check_out_index');
            $table->dropIndex('bookings_created_at_index');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex('payments_booking_status_index');
            $table->dropIndex('payments_payment_method_index');
            $table->dropIndex('payments_paid_at_index');
        });
    }
};
