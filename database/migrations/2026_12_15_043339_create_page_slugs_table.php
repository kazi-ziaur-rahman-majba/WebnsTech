<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('page_slugs')) {
            Schema::create('page_slugs', function (Blueprint $table) {
                $table->id();
                $table->string('route_name')->unique();
                $table->string('page_label');
                $table->string('default_slug');
                $table->string('custom_slug')->nullable()->unique();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('page_slugs');
    }
};
