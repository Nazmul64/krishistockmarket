<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Persistent DB token store so bKash Grant Token is strictly limited (max 2/hr) & reused/refreshed
        if (!Schema::hasTable('bkash_tokens')) {
            Schema::create('bkash_tokens', function (Blueprint $table) {
                $table->id();
                $table->string('mode', 20)->unique(); // live or sandbox
                $table->text('id_token')->nullable();
                $table->text('refresh_token')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamp('grant_window_start')->nullable();
                $table->unsignedInteger('grant_calls_count')->default(0);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('shop_orders')) {
            Schema::table('shop_orders', function (Blueprint $table) {
                if (!Schema::hasColumn('shop_orders', 'bkash_payment_id')) {
                    $table->string('bkash_payment_id', 120)->nullable();
                }
                if (!Schema::hasColumn('shop_orders', 'bkash_trx_id')) {
                    $table->string('bkash_trx_id', 100)->nullable();
                }
                if (!Schema::hasColumn('shop_orders', 'bkash_discount_amount')) {
                    $table->decimal('bkash_discount_amount', 12, 2)->default(0);
                }
                if (!Schema::hasColumn('shop_orders', 'bkash_paid_amount')) {
                    $table->decimal('bkash_paid_amount', 12, 2)->default(0);
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('bkash_tokens');
    }
};
