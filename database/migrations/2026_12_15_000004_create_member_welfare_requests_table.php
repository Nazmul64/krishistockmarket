<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('member_welfare_requests')) {
            Schema::create('member_welfare_requests', function (Blueprint $table) {
                $table->id();
                $table->string('request_code', 50)->unique();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('card_number', 50)->nullable()->index();
                $table->string('member_name', 255);
                $table->string('member_phone', 50)->index();
                $table->string('member_address', 500)->nullable();
                $table->string('category', 50)->index(); // healthcare, education, social_marriage
                $table->string('beneficiary_name', 255);
                $table->string('beneficiary_relation', 100)->default('সন্তান');
                $table->string('institution_name', 255)->nullable();
                $table->string('sub_purpose', 255)->nullable();
                $table->date('event_or_admission_date')->nullable();
                $table->decimal('requested_amount', 15, 2)->default(0);
                $table->decimal('approved_amount', 15, 2)->default(0);
                $table->text('description')->nullable();
                $table->string('document_file', 255)->nullable();
                $table->string('source_platform', 30)->default('website')->index(); // website, app
                $table->string('status', 30)->default('pending')->index(); // pending, under_review, approved, disbursed, rejected
                $table->text('admin_notes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('member_welfare_requests');
    }
};
