<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sector_investors')) {
            Schema::create('sector_investors', function (Blueprint $table) {
                $table->id();
                $table->string('sector_slug', 100)->index();
                $table->string('sector_name', 255);
                $table->unsignedBigInteger('application_id')->nullable()->index();
                $table->string('investor_code', 50)->unique();
                $table->string('name', 255);
                $table->string('phone', 50)->index();
                $table->string('email', 255)->nullable();
                $table->string('nid_number', 100)->nullable();
                $table->text('address')->nullable();
                $table->string('photo', 255)->nullable();
                $table->decimal('investment_amount', 15, 2)->default(0);
                $table->decimal('profit_rate', 6, 2)->default(0);
                $table->string('payout_cycle', 30)->default('monthly'); // monthly, quarterly, yearly, maturity
                $table->unsignedSmallInteger('duration_years')->default(1);
                $table->decimal('expected_periodic_profit', 15, 2)->default(0);
                $table->decimal('expected_total_profit', 15, 2)->default(0);
                $table->decimal('total_return_with_profit', 15, 2)->default(0);
                $table->decimal('total_profit_paid', 15, 2)->default(0);
                $table->date('start_date')->nullable();
                $table->date('maturity_date')->nullable();
                $table->string('status', 30)->default('active')->index(); // active, completed, cancelled
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('sector_investor_payouts')) {
            Schema::create('sector_investor_payouts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('sector_investor_id')->index();
                $table->decimal('amount', 15, 2);
                $table->date('payout_date');
                $table->string('payout_period', 100)->nullable();
                $table->string('payment_method', 50)->default('Cash');
                $table->string('reference_no', 100)->nullable();
                $table->text('notes')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();

                $table->foreign('sector_investor_id')
                    ->references('id')
                    ->on('sector_investors')
                    ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sector_investor_payouts');
        Schema::dropIfExists('sector_investors');
    }
};
