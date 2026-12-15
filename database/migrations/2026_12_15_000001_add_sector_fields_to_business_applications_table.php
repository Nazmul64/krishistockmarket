<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('business_applications')) {
            Schema::table('business_applications', function (Blueprint $table) {
                if (!Schema::hasColumn('business_applications', 'sector_slug')) {
                    $table->string('sector_slug', 100)->nullable()->index()->after('type');
                }
                if (!Schema::hasColumn('business_applications', 'sector_name')) {
                    $table->string('sector_name', 255)->nullable()->after('sector_slug');
                }
                if (!Schema::hasColumn('business_applications', 'duration_years')) {
                    $table->string('duration_years', 100)->nullable()->after('amount');
                }
                if (!Schema::hasColumn('business_applications', 'preferred_plan')) {
                    $table->string('preferred_plan', 255)->nullable()->after('duration_years');
                }
                if (!Schema::hasColumn('business_applications', 'source_platform')) {
                    $table->string('source_platform', 30)->nullable()->default('website')->index()->after('source_info');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('business_applications')) {
            Schema::table('business_applications', function (Blueprint $table) {
                $cols = ['sector_slug', 'sector_name', 'duration_years', 'preferred_plan', 'source_platform'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('business_applications', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
