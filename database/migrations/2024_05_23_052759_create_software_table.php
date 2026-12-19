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
        if (! Schema::hasTable('software')) {
            Schema::create('software', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->string('short_name');
                $table->text('logo');
                $table->text('image');
                $table->text('alt');
                $table->text('logo_alt');
                $table->text('featured_description')->nullable();
                $table->text('more_product_description')->nullable();
                $table->text('short_description');
                $table->longText('description')->nullable();
                $table->string('feature_one');
                $table->string('feature_two');
                $table->string('feature_three');
                $table->text('software_slug');
                $table->string('status')->default('active');
                $table->string('popular_status')->default('active');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('software');
    }
};
