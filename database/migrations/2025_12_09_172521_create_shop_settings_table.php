<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShopSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shop_settings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('shop_id')->constrained('shops')->onDelete('cascade');
            $table->string('currency', 10)->default('₹');
            $table->decimal('tax_rate_cash', 5, 2)->default(23.00);
            $table->decimal('tax_rate_card', 5, 2)->default(5.00);
            $table->decimal('tax_rate_wallet', 5, 2)->default(0.00);
            $table->boolean('tax_enabled')->default(true);
            $table->string('shop_name')->nullable();
            $table->text('shop_address')->nullable();
            $table->string('shop_phone')->nullable();
            $table->string('shop_email')->nullable();
            $table->text('receipt_footer_message')->nullable();
            $table->timestamps();
            
            $table->unique('shop_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('shop_settings');
    }
}
