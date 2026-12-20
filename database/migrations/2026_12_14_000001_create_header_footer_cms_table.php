<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('header_footer_cms')) {
    Schema::create('header_footer_cms', function (Blueprint $table) {
                $table->id();
    
                // Header Settings
                $table->string('header_phone')->nullable();
                $table->string('header_email')->nullable();
                $table->string('header_logo')->nullable();
                $table->string('header_button_text')->default('Book a Demo');
                $table->string('header_button_url')->nullable();
    
                // Social Media Links
                $table->string('linkedin_url')->nullable();
                $table->string('facebook_url')->nullable();
                $table->string('youtube_url')->nullable();
                $table->string('pinterest_url')->nullable();
                $table->string('twitter_url')->nullable();
                $table->string('quora_url')->nullable();
    
                // Footer Settings
                $table->string('footer_logo')->nullable();
                $table->string('footer_contact_title')->default('Contact Us');
                $table->string('footer_phone')->nullable();
                $table->text('footer_address')->nullable();
                $table->string('footer_subscribe_title')->default('Subscribe');
                $table->text('footer_subscribe_subtitle')->nullable();
                $table->string('footer_nbr_logo')->nullable();
                $table->string('footer_nbr_url')->nullable();
                $table->string('footer_basis_logo')->nullable();
                $table->string('footer_basis_url')->nullable();
                $table->text('footer_copyright')->nullable();
    
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('header_footer_cms');
    }
};
