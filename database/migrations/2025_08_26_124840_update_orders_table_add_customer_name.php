<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Make `id` auto-increment if not already
            $table->bigIncrements('id')->change();

            // Add customer_name column
            $table->string('customer_name')->after('user_id');

            // Add indexes for foreign keys
            $table->index('table_id', 'orders_table_id_foreign');
            $table->index('user_id', 'orders_user_id_foreign');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('customer_name');
            $table->dropIndex('orders_table_id_foreign');
            $table->dropIndex('orders_user_id_foreign');

            // revert id to normal bigInt (not auto-increment) if needed
            $table->bigInteger('id')->unsigned()->change();
        });
    }
};
