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
        if (!Schema::hasTable('blog_categories')) {
            Schema::create('blog_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->tinyInteger('status')->default(1)->comment('1=Active, 0=Inactive');
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('blog_tags')) {
            Schema::create('blog_tags', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('blogs')) {
            Schema::create('blogs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('blog_category_id')->constrained('blog_categories')->onDelete('cascade');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('image')->nullable();
                $table->text('short_description')->nullable();
                $table->longText('description');
                $table->text('tags')->nullable()->comment('Comma-separated tags');
                $table->unsignedBigInteger('views')->default(0);
                $table->tinyInteger('status')->default(1)->comment('1=Published, 0=Draft');
                $table->boolean('is_featured')->default(false);
                $table->timestamp('published_at')->nullable();
                $table->timestamps();

                $table->index('status');
                $table->index('published_at');
            });
        }

        if (!Schema::hasTable('blog_blog_tag')) {
            Schema::create('blog_blog_tag', function (Blueprint $table) {
                $table->id();
                $table->foreignId('blog_id')->constrained('blogs')->onDelete('cascade');
                $table->foreignId('blog_tag_id')->constrained('blog_tags')->onDelete('cascade');
                $table->unique(['blog_id', 'blog_tag_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_blog_tag');
        Schema::dropIfExists('blogs');
        Schema::dropIfExists('blog_tags');
        Schema::dropIfExists('blog_categories');
    }
};
