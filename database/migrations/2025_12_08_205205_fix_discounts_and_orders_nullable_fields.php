<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixDiscountsAndOrdersNullableFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Make discount date fields nullable
        DB::statement('ALTER TABLE discounts MODIFY start_date DATE NULL');
        DB::statement('ALTER TABLE discounts MODIFY end_date DATE NULL');

        // Make order payment_method nullable
        DB::statement('ALTER TABLE orders MODIFY payment_method VARCHAR(20) NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('ALTER TABLE discounts MODIFY start_date DATE NOT NULL');
        DB::statement('ALTER TABLE discounts MODIFY end_date DATE NOT NULL');
        DB::statement('ALTER TABLE orders MODIFY payment_method VARCHAR(20) NOT NULL');
    }
}
