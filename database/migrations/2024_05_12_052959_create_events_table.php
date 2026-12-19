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
        if (! Schema::hasTable('events')) {
            Schema::create('events', function (Blueprint $table) {
                $table->id();
                $table->foreignId('event_category_id');
                $table->string('title')->unique();
                $table->text('image');
                $table->string('alt');
                $table->string('date_time');
                $table->string('location');
                $table->string('tag');
                $table->text('short_description');
                $table->longText('description');
                $table->string('event_status');
                $table->string('event_slug')->unique();
                $table->string('status')->default('Publish');
                $table->string('popular_status')->default('inActive');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
