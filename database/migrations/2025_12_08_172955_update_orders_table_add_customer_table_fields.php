<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateOrdersTableAddCustomerTableFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignUuid('customer_id')->nullable()->after('cashier_id')->constrained('customers')->onDelete('set null');
            $table->foreignUuid('table_id')->nullable()->after('customer_id')->constrained('tables')->onDelete('set null');
            $table->foreignUuid('discount_id')->nullable()->after('table_id')->constrained('discounts')->onDelete('set null');
            $table->foreignUuid('shift_id')->nullable()->after('discount_id')->constrained('shifts')->onDelete('set null');
            $table->text('notes')->nullable()->after('status');
            $table->string('customer_name')->nullable()->after('notes');
            $table->string('customer_phone')->nullable()->after('customer_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['table_id']);
            $table->dropForeign(['discount_id']);
            $table->dropForeign(['shift_id']);
            $table->dropColumn(['customer_id', 'table_id', 'discount_id', 'shift_id', 'notes', 'customer_name', 'customer_phone']);
        });
    }
}
