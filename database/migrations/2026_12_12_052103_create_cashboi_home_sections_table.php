<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('cashboi_home_sections')) {
            Schema::create('cashboi_home_sections', function (Blueprint $table) {
                $table->id();
                $table->string('section_key')->unique();
                $table->string('title');
                $table->json('content')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cashboi_home_sections');
    }
};
