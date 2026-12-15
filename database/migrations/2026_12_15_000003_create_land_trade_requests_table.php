<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('land_trade_requests')) {
            Schema::create('land_trade_requests', function (Blueprint $table) {
                $table->id();
                $table->string('request_code', 50)->unique();
                $table->string('role_type', 20)->index(); // buyer, seller
                $table->string('name', 255);
                $table->string('phone', 50)->index();
                $table->string('email', 255)->nullable();
                $table->string('address', 500)->nullable();
                $table->string('land_type', 100)->nullable();
                $table->string('district', 100)->nullable()->index();
                $table->string('upazila', 100)->nullable();
                $table->string('mouza', 150)->nullable();
                $table->string('land_location', 500)->nullable();
                $table->string('land_area', 100)->nullable();
                $table->string('dag_number', 100)->nullable();
                $table->string('khatian_number', 100)->nullable();
                $table->string('expected_price', 100)->nullable();
                $table->text('description')->nullable();
                $table->string('land_image', 255)->nullable();
                $table->string('source_platform', 30)->default('website')->index(); // website, app
                $table->string('status', 30)->default('pending')->index(); // pending, contacted, verified, completed, rejected
                $table->text('admin_notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('land_trade_requests');
    }
};
