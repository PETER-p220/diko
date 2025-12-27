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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('provider_id')->constrained('providers')->onDelete('cascade');
            $table->decimal('total_price', 10, 2);
            $table->enum('status', ['placed', 'accepted', 'declined', 'assigned', 'in_transit', 'delivered', 'cancelled'])->default('placed');
            $table->timestamp('order_time')->useCurrent();
            $table->string('delivery_address', 500)->nullable();
            $table->decimal('delivery_lat', 10, 6)->nullable();
            $table->decimal('delivery_long', 10, 6)->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
