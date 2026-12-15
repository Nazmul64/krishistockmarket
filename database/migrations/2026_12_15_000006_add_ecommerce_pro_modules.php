<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Product Sizes Master Table
        if (!Schema::hasTable('shop_sizes')) {
            Schema::create('shop_sizes', function (Blueprint $table) {
                $table->id();
                $table->string('name', 60);
                $table->string('code', 30)->nullable();
                $table->integer('order_num')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            $now = now();
            DB::table('shop_sizes')->insert([
                ['name' => 'S', 'code' => 'S', 'order_num' => 1, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'M', 'code' => 'M', 'order_num' => 2, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'L', 'code' => 'L', 'order_num' => 3, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'XL', 'code' => 'XL', 'order_num' => 4, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'XXL', 'code' => 'XXL', 'order_num' => 5, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        // 2. Product Colors Master Table
        if (!Schema::hasTable('shop_colors')) {
            Schema::create('shop_colors', function (Blueprint $table) {
                $table->id();
                $table->string('name', 60);
                $table->string('hex_code', 20)->default('#007e8a');
                $table->integer('order_num')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            $now = now();
            DB::table('shop_colors')->insert([
                ['name' => 'Black', 'hex_code' => '#111827', 'order_num' => 1, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'White', 'hex_code' => '#f8fafc', 'order_num' => 2, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Red', 'hex_code' => '#dc2626', 'order_num' => 3, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Blue', 'hex_code' => '#2563eb', 'order_num' => 4, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Green', 'hex_code' => '#059669', 'order_num' => 5, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        // 3. Add available_sizes & available_colors JSON to shop_products
        if (Schema::hasTable('shop_products')) {
            Schema::table('shop_products', function (Blueprint $table) {
                if (!Schema::hasColumn('shop_products', 'available_sizes')) {
                    $table->json('available_sizes')->nullable()->after('has_variants');
                }
                if (!Schema::hasColumn('shop_products', 'available_colors')) {
                    $table->json('available_colors')->nullable()->after('available_sizes');
                }
            });
        }

        // 4. Add selected_size & selected_color to shop_order_items
        if (Schema::hasTable('shop_order_items')) {
            Schema::table('shop_order_items', function (Blueprint $table) {
                if (!Schema::hasColumn('shop_order_items', 'selected_size')) {
                    $table->string('selected_size', 60)->nullable()->after('variant_details');
                }
                if (!Schema::hasColumn('shop_order_items', 'selected_color')) {
                    $table->string('selected_color', 60)->nullable()->after('selected_size');
                }
            });
        }

        // 5. Add courier sync & fraud score columns to shop_orders
        if (Schema::hasTable('shop_orders')) {
            Schema::table('shop_orders', function (Blueprint $table) {
                if (!Schema::hasColumn('shop_orders', 'courier_consignment_id')) {
                    $table->string('courier_consignment_id', 100)->nullable()->after('tracking_code');
                }
                if (!Schema::hasColumn('shop_orders', 'courier_status')) {
                    $table->string('courier_status', 60)->nullable()->after('courier_consignment_id');
                }
                if (!Schema::hasColumn('shop_orders', 'courier_synced_at')) {
                    $table->timestamp('courier_synced_at')->nullable()->after('courier_status');
                }
                if (!Schema::hasColumn('shop_orders', 'fraud_score')) {
                    $table->integer('fraud_score')->nullable()->after('courier_synced_at');
                }
                if (!Schema::hasColumn('shop_orders', 'fraud_status')) {
                    $table->string('fraud_status', 40)->nullable()->after('fraud_score');
                }
            });
        }

        // 6. Ensure admin_reply & customer_phone columns on ecommerce_product_reviews
        if (Schema::hasTable('ecommerce_product_reviews')) {
            Schema::table('ecommerce_product_reviews', function (Blueprint $table) {
                if (!Schema::hasColumn('ecommerce_product_reviews', 'customer_phone')) {
                    $table->string('customer_phone', 30)->nullable();
                }
                if (!Schema::hasColumn('ecommerce_product_reviews', 'admin_reply')) {
                    $table->text('admin_reply')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('shop_sizes');
        Schema::dropIfExists('shop_colors');
    }
};
