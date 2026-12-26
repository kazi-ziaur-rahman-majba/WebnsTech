<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('product_landing_pages')) {
            Schema::create('product_landing_pages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('software_id')->unique();
                $table->unsignedBigInteger('page_slug_id')->nullable();
                $table->boolean('is_active')->default(true);
                $table->json('sections')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('product_landing_pages');
    }
};
