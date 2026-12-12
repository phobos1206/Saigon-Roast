<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // null = guest order

            $table->string('customer_name', 100);
            $table->string('customer_email', 150);
            $table->string('customer_phone', 20);
            $table->string('shipping_address');
            $table->string('shipping_city', 100);
            $table->text('note')->nullable();

            $table->string('payment_method', 20);                 // cod | card
            $table->string('payment_status', 20)->default('unpaid'); // unpaid | paid
            $table->timestamp('paid_at')->nullable();
            $table->string('status', 20)->default('pending')->index(); // see App\Enums\OrderStatus

            // All amounts are whole VND, frozen at the moment of purchase.
            $table->unsignedBigInteger('guest_subtotal');
            $table->unsignedBigInteger('member_discount')->default(0);
            $table->unsignedBigInteger('subtotal');
            $table->string('coupon_code', 50)->nullable();
            $table->unsignedBigInteger('coupon_discount')->default(0);
            $table->unsignedBigInteger('delivery_fee')->default(0);
            $table->unsignedBigInteger('total');

            $table->timestamps();
            $table->index(['customer_email', 'order_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
