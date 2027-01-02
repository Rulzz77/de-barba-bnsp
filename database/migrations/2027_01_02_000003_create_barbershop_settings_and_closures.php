<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barbershop_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('setting_key', 40)->unique();
            $table->time('open_time');
            $table->time('close_time');
            $table->json('closed_days')->nullable();
            $table->timestamps();
        });

        Schema::create('shop_closures', function (Blueprint $table): void {
            $table->id();
            $table->date('closed_date')->unique();
            $table->string('reason', 160)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shop_closures');
        Schema::dropIfExists('barbershop_settings');
    }
};
