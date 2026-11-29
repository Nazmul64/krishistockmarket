<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Modify supplier_supplies status column from enum to varchar(50)
        try {
            DB::statement("ALTER TABLE supplier_supplies MODIFY status VARCHAR(50) NOT NULL DEFAULT 'pending'");
        } catch (\Throwable $e) {
            // fallback if already modified or sqlite
        }

        // 2. Add tracking and agent confirmation columns to supplier_supplies
        if (Schema::hasTable('supplier_supplies')) {
            Schema::table('supplier_supplies', function (Blueprint $table) {
                if (!Schema::hasColumn('supplier_supplies', 'agent_point_id')) {
                    $table->unsignedBigInteger('agent_point_id')->nullable()->after('delivery_note');
                }
                if (!Schema::hasColumn('supplier_supplies', 'dispatch_id')) {
                    $table->unsignedBigInteger('dispatch_id')->nullable()->after('agent_point_id');
                }
                if (!Schema::hasColumn('supplier_supplies', 'received_quantity')) {
                    $table->decimal('received_quantity', 12, 2)->nullable()->after('dispatch_id');
                }
                if (!Schema::hasColumn('supplier_supplies', 'agent_receive_note')) {
                    $table->text('agent_receive_note')->nullable()->after('received_quantity');
                }
                if (!Schema::hasColumn('supplier_supplies', 'agent_received_at')) {
                    $table->timestamp('agent_received_at')->nullable()->after('agent_receive_note');
                }
                if (!Schema::hasColumn('supplier_supplies', 'agent_user_id')) {
                    $table->unsignedBigInteger('agent_user_id')->nullable()->after('agent_received_at');
                }
                if (!Schema::hasColumn('supplier_supplies', 'dispatched_at')) {
                    $table->timestamp('dispatched_at')->nullable()->after('agent_user_id');
                }
                if (!Schema::hasColumn('supplier_supplies', 'dispatched_by')) {
                    $table->unsignedBigInteger('dispatched_by')->nullable()->after('dispatched_at');
                }
            });
        }

        // 3. Create app_notifications table for real-time notifications
        if (!Schema::hasTable('app_notifications')) {
            Schema::create('app_notifications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('target_role', 50)->nullable()->index();
                $table->string('title');
                $table->text('message');
                $table->string('type', 50)->default('info');
                $table->string('link')->nullable();
                $table->boolean('is_read')->default(false)->index();
                $table->json('data')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('supplier_supplies')) {
            Schema::table('supplier_supplies', function (Blueprint $table) {
                $columns = ['agent_point_id', 'dispatch_id', 'received_quantity', 'agent_receive_note', 'agent_received_at', 'agent_user_id', 'dispatched_at', 'dispatched_by'];
                foreach ($columns as $col) {
                    if (Schema::hasColumn('supplier_supplies', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        Schema::dropIfExists('app_notifications');
    }
};
