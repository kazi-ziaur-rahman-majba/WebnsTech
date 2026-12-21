<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('team_departments')) {
            Schema::create('team_departments', function (Blueprint $table) {
                $table->id();
                $table->string('name')->unique();
                $table->string('subtitle')->nullable()->default('OUR TEAM MEMBERS');
                $table->string('slug')->unique();
                $table->integer('sort_order')->default(0);
                $table->string('status')->default('active');
                $table->timestamps();
            });

            $defaults = [
                ['name' => 'Board of Directors', 'subtitle' => 'OUR TOP MANAGEMENT', 'sort_order' => 1],
                ['name' => 'Management', 'subtitle' => 'OUR TEAM MEMBERS', 'sort_order' => 2],
                ['name' => 'Business Development', 'subtitle' => 'OUR TEAM MEMBERS', 'sort_order' => 3],
                ['name' => 'Digital Marketing', 'subtitle' => 'OUR TEAM MEMBERS', 'sort_order' => 4],
                ['name' => 'Software Development', 'subtitle' => 'OUR TEAM MEMBERS', 'sort_order' => 5],
            ];

            $now = now();
            foreach ($defaults as $dept) {
                DB::table('team_departments')->insert([
                    'name' => $dept['name'],
                    'subtitle' => $dept['subtitle'],
                    'slug' => Str::slug($dept['name']),
                    'sort_order' => $dept['sort_order'],
                    'status' => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('team_departments');
    }
};
