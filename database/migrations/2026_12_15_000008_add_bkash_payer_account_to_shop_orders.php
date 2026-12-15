<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('shop_orders') && !Schema::hasColumn('shop_orders', 'bkash_payer_account')) {
            Schema::table('shop_orders', function (Blueprint $table) {
                $table->string('bkash_payer_account', 40)->nullable()->after('bkash_trx_id');
            });
        }
    }

    public function down(): void
    {
        //
    }
};
