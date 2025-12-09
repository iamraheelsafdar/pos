<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('shop_id')->constrained('shops')->onDelete('cascade');
            $table->foreignUuid('cashier_id')->constrained('users')->onDelete('cascade');
            $table->uuid('customer_id')->nullable();
            $table->uuid('table_id')->nullable();
            $table->uuid('discount_id')->nullable();
            $table->uuid('shift_id')->nullable();
            $table->string('order_number', 100);
            $table->string('type', 20); // dine-in, takeaway, delivery
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount', 10, 2);
            $table->decimal('tax', 10, 2);
            $table->decimal('service_charges', 10, 2);
            $table->decimal('total_amount', 10, 2);
            $table->string('payment_method', 20)->nullable(); // cash, card, wallet
            $table->string('status', 20); // pending, paid, cancelled
            $table->text('notes')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
