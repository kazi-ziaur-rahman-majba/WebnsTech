<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('industry_page_settings', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow')->default('Our Prestigious Clients');
            $table->string('hero_title');
            $table->text('hero_subtitle');
            $table->string('hero_primary_cta_label')->default('See all clients');
            $table->string('hero_primary_cta_url')->default('#featured');
            $table->string('hero_secondary_cta_label')->default('Request a Demo');
            $table->string('hero_secondary_cta_url')->default('#demo');
            $table->string('hero_badge_top_number')->default('51');
            $table->string('hero_badge_top_label')->default('organisations');
            $table->string('hero_badge_bottom_number')->default('22');
            $table->string('hero_badge_bottom_label')->default('pharma companies');
            $table->json('stats')->nullable();
            $table->string('featured_title')->default('Our Trusted Clients');
            $table->text('featured_subtitle')->nullable();
            $table->string('directory_title')->default('Our complete client list');
            $table->text('directory_subtitle')->nullable();
            $table->string('groups_title')->default('Groups that run several companies with us');
            $table->text('groups_subtitle')->nullable();
            $table->string('solutions_title')->default('Solutions built for these sectors');
            $table->text('solutions_subtitle')->nullable();
            $table->string('faq_title')->default('Questions buyers ask');
            $table->string('cta_title')->default('Join the companies that run on Steps ERP');
            $table->text('cta_subtitle')->nullable();
            $table->string('cta_phone')->nullable();
            $table->string('cta_email')->nullable();
            $table->string('cta_address')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->timestamps();
        });

        Schema::create('industry_clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('short_name')->nullable();
            $table->string('monogram', 8)->nullable();
            $table->string('sector_slug', 40)->index();
            $table->string('sector_label', 80);
            $table->string('logo_path')->nullable();
            $table->string('website_url', 2048)->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_hero_showcase')->default(false)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('industry_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('subtitle')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('website_url', 2048)->nullable();
            $table->json('entities')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('industry_solutions', function (Blueprint $table) {
            $table->id();
            $table->string('badge', 100);
            $table->string('title');
            $table->text('description');
            $table->string('url', 2048);
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();
        });

        Schema::create('industry_faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('industry_faqs');
        Schema::dropIfExists('industry_solutions');
        Schema::dropIfExists('industry_groups');
        Schema::dropIfExists('industry_clients');
        Schema::dropIfExists('industry_page_settings');
    }
};
