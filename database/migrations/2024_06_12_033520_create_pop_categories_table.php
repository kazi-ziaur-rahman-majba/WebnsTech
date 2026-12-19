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
        if (! Schema::hasTable('pop_categories')) {
            Schema::create('pop_categories', function (Blueprint $table) {
                $table->id();
                $table->text('name');
                $table->text('category_slug');
                $table->string('status')->default('active');
                $table->timestamps();
            });
        }

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pop_categories');
    }
};
