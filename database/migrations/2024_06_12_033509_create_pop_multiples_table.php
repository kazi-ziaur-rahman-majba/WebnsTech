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
        if (! Schema::hasTable('pop_multiples')) {
            Schema::create('pop_multiples', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pop_category_id');
                $table->text('image');
                $table->text('alt');
                $table->text('slug')->nullable();
                $table->string('btn_name')->nullable();
                $table->string('status')->default('Draft');
                $table->string('first_status')->default('Off');
                $table->timestamps();
            });
        }

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pop_multiples');
    }
};
