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
        Schema::create('delivery_agents', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 50)->unique();
            $table->string('email')->unique()->nullable();
            $table->string('password');
            $table->string('vehicle_type', 100)->nullable();
            $table->string('license_number', 100)->nullable();
            $table->decimal('location_lat', 10, 6)->nullable();
            $table->decimal('location_long', 10, 6)->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_agents');
    }
};
