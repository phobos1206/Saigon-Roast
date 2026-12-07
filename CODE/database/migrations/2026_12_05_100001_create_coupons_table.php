<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// NOTE: coupons are managed in the admin area. If the admin owner already has this table,
// delete this file and keep theirs (columns used by checkout: code, type, value, min_subtotal,
// usage_limit, used_count, is_active, expires_at).
return new class extends Migration {
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();            // stored UPPERCASE
            $table->string('type', 10);                       // 'percent' | 'fixed'
            $table->unsignedBigInteger('value');              // percent (1-100) or VND amount
            $table->unsignedBigInteger('min_subtotal')->default(0);
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
