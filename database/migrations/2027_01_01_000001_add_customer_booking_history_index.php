<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            // Supports the customer history query: WHERE user_id = ? ORDER BY schedule_at.
            $table->index(['user_id', 'schedule_at'], 'bookings_customer_history_idx');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table): void {
            $table->dropIndex('bookings_customer_history_idx');
        });
    }
};
