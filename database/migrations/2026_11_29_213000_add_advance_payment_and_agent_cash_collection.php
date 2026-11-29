<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Update monthly_bazaar_orders
        Schema::table('monthly_bazaar_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('monthly_bazaar_orders', 'advance_amount')) {
                $table->decimal('advance_amount', 12, 2)->default(0)->after('total_price');
            }
            if (!Schema::hasColumn('monthly_bazaar_orders', 'due_amount')) {
                $table->decimal('due_amount', 12, 2)->default(0)->after('advance_amount');
            }
            if (!Schema::hasColumn('monthly_bazaar_orders', 'collected_cash_by_agent')) {
                $table->decimal('collected_cash_by_agent', 12, 2)->default(0)->after('due_amount');
            }
            if (!Schema::hasColumn('monthly_bazaar_orders', 'agent_point_id')) {
                $table->unsignedBigInteger('agent_point_id')->nullable()->after('agent_point');
            }
            if (!Schema::hasColumn('monthly_bazaar_orders', 'agent_status')) {
                $table->string('agent_status', 50)->default('pending')->after('status')->comment('pending,accepted,ready_for_collection,delivered,rejected');
            }
            if (!Schema::hasColumn('monthly_bazaar_orders', 'agent_collected_at')) {
                $table->timestamp('agent_collected_at')->nullable()->after('agent_status');
            }
            if (!Schema::hasColumn('monthly_bazaar_orders', 'agent_collected_by')) {
                $table->unsignedBigInteger('agent_collected_by')->nullable()->after('agent_collected_at');
            }
        });

        // 2. Update monthly_market_requests
        Schema::table('monthly_market_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('monthly_market_requests', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('total_estimated_amount');
            }
            if (!Schema::hasColumn('monthly_market_requests', 'pay_from_number')) {
                $table->string('pay_from_number')->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('monthly_market_requests', 'trx_number')) {
                $table->string('trx_number')->nullable()->after('pay_from_number');
            }
            if (!Schema::hasColumn('monthly_market_requests', 'screenshot')) {
                $table->string('screenshot')->nullable()->after('trx_number');
            }
            if (!Schema::hasColumn('monthly_market_requests', 'advance_amount')) {
                $table->decimal('advance_amount', 12, 2)->default(0)->after('screenshot');
            }
            if (!Schema::hasColumn('monthly_market_requests', 'due_amount')) {
                $table->decimal('due_amount', 12, 2)->default(0)->after('advance_amount');
            }
            if (!Schema::hasColumn('monthly_market_requests', 'collected_cash_by_agent')) {
                $table->decimal('collected_cash_by_agent', 12, 2)->default(0)->after('due_amount');
            }
            if (!Schema::hasColumn('monthly_market_requests', 'agent_collected_at')) {
                $table->timestamp('agent_collected_at')->nullable()->after('collected_cash_by_agent');
            }
            if (!Schema::hasColumn('monthly_market_requests', 'agent_collected_by')) {
                $table->unsignedBigInteger('agent_collected_by')->nullable()->after('agent_collected_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('monthly_bazaar_orders', function (Blueprint $table) {
            $table->dropColumn([
                'advance_amount',
                'due_amount',
                'collected_cash_by_agent',
                'agent_point_id',
                'agent_status',
                'agent_collected_at',
                'agent_collected_by'
            ]);
        });

        Schema::table('monthly_market_requests', function (Blueprint $table) {
            $table->dropColumn([
                'payment_method',
                'pay_from_number',
                'trx_number',
                'screenshot',
                'advance_amount',
                'due_amount',
                'collected_cash_by_agent',
                'agent_collected_at',
                'agent_collected_by'
            ]);
        });
    }
};
