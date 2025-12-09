<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateShopSettingsAddMultipleAddressesPhones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('shop_settings', function (Blueprint $table) {
            // Change shop_address and shop_phone to JSON to support multiple values
            $table->json('shop_addresses')->nullable()->after('shop_address');
            $table->json('shop_phones')->nullable()->after('shop_phone');
        });
        
        // Migrate existing data to JSON format
        \DB::statement("UPDATE shop_settings SET shop_addresses = JSON_ARRAY(shop_address) WHERE shop_address IS NOT NULL");
        \DB::statement("UPDATE shop_settings SET shop_phones = JSON_ARRAY(shop_phone) WHERE shop_phone IS NOT NULL");
        
        Schema::table('shop_settings', function (Blueprint $table) {
            // Keep old columns for backward compatibility but make them nullable
            // They can be removed later if needed
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('shop_settings', function (Blueprint $table) {
            $table->dropColumn(['shop_addresses', 'shop_phones']);
        });
    }
}
