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
        if (! Schema::hasTable('about_details')) {
            Schema::create('about_details', function (Blueprint $table) {
                $table->id();
                $table->text('image')->nullable();
                $table->string('header')->nullable();
                $table->text('alt')->nullable();
                $table->longText('description')->nullable();
                $table->string('status')->default('Publish');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_details');
    }
};
