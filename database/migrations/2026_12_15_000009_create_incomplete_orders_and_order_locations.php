<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('shop_incomplete_orders')) {
            Schema::create('shop_incomplete_orders', function (Blueprint $table) {
                $table->id();
                $table->string('session_key', 120)->nullable()->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('name', 150)->nullable();
                $table->string('phone', 40)->index();
                $table->string('email', 150)->nullable();
                $table->string('district', 100)->nullable()->index();
                $table->string('thana', 120)->nullable()->index();
                $table->text('address')->nullable();
                $table->json('items')->nullable();
                $table->decimal('subtotal', 12, 2)->default(0);
                $table->string('source', 30)->default('website'); // website | app
                $table->string('status', 30)->default('incomplete')->index(); // incomplete | contacted | converted | cancelled
                $table->unsignedBigInteger('converted_order_id')->nullable();
                $table->text('admin_note')->nullable();
                $table->string('ip_address', 60)->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('shop_orders')) {
            Schema::table('shop_orders', function (Blueprint $table) {
                if (!Schema::hasColumn('shop_orders', 'district')) {
                    $table->string('district', 100)->nullable()->after('city')->index();
                }
                if (!Schema::hasColumn('shop_orders', 'thana')) {
                    $table->string('thana', 120)->nullable()->after('district')->index();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('shop_incomplete_orders');

        if (Schema::hasTable('shop_orders')) {
            Schema::table('shop_orders', function (Blueprint $table) {
                if (Schema::hasColumn('shop_orders', 'thana')) {
                    $table->dropColumn('thana');
                }
                if (Schema::hasColumn('shop_orders', 'district')) {
                    $table->dropColumn('district');
                }
            });
        }
    }
};
