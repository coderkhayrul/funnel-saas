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
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('invoice_no', 64);
            $table->string('customer_name');
            $table->string('customer_phone', 32)->index();
            $table->text('customer_address')->nullable();
            $table->string('delivery_zone', 50)->nullable();
            $table->decimal('subtotal', 12, 2);
            $table->decimal('delivery_charge', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);
            $table->string('payment_method', 50)->default('cod');
            $table->string('payment_status', 32)->default('unpaid');
            $table->string('order_status', 32)->default('pending');
            $table->string('courier_name', 50)->nullable();
            $table->string('consignment_id', 100)->nullable()->index();
            $table->decimal('fraud_risk_score', 5, 2)->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'invoice_no']);
            $table->index(['tenant_id', 'order_status']);
            $table->index(['tenant_id', 'created_at']);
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
