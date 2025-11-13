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
            $table->string('order_number', '191')->unique();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'])->default('pending');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('shipping_amount', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->string('currency', 3)->default('PKR');

            // Shipping Information
            $table->string('shipping_first_name', '191');
            $table->string('shipping_last_name', '191');
            $table->string('shipping_email', '191');
            $table->string('shipping_phone', '191');
            $table->text('shipping_address');
            $table->string('shipping_city', '191');
            $table->string('shipping_state', '191');
            $table->string('shipping_postal_code', '191');
            $table->string('shipping_country', '191')->default('Pakistan');

            // Billing Information
            $table->boolean('billing_same_as_shipping')->default(true);
            $table->string('billing_first_name', '191')->nullable();
            $table->string('billing_last_name', '191')->nullable();
            $table->string('billing_email', '191')->nullable();
            $table->string('billing_phone', '191')->nullable();
            $table->text('billing_address')->nullable();
            $table->string('billing_city', '191')->nullable();
            $table->string('billing_state', '191')->nullable();
            $table->string('billing_postal_code', '191')->nullable();
            $table->string('billing_country', '191')->nullable();

            $table->text('notes')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();

            $table->index(['customer_id', 'status']);
            $table->index('order_number');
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
