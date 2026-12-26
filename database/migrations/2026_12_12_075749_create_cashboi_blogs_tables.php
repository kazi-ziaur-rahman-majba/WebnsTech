<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('cashboi_blog_categories')) {
            Schema::create('cashboi_blog_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('status')->default('active');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('cashboi_blogs')) {
            Schema::create('cashboi_blogs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->nullable()->constrained('cashboi_blog_categories')->nullOnDelete();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('author')->default('CashBoi Team');
                $table->string('image')->nullable();
                $table->string('alt')->nullable();
                $table->text('short_description')->nullable();
                $table->longText('description')->nullable();
                $table->unsignedInteger('reading_minutes')->default(3);
                $table->string('status')->default('Publish');
                $table->timestamp('published_at')->nullable();
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cashboi_blogs');
        Schema::dropIfExists('cashboi_blog_categories');
    }
};
