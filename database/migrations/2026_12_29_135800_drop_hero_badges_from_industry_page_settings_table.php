<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('industry_page_settings', function (Blueprint $table) {
            $columns = [
                'hero_badge_top_number',
                'hero_badge_top_label',
                'hero_badge_bottom_number',
                'hero_badge_bottom_label',
            ];

            $existing = array_filter($columns, fn (string $col) => Schema::hasColumn('industry_page_settings', $col));

            if (! empty($existing)) {
                $table->dropColumn($existing);
            }
        });
    }

    public function down(): void
    {
        Schema::table('industry_page_settings', function (Blueprint $table) {
            $table->string('hero_badge_top_number')->default('51')->after('hero_secondary_cta_url');
            $table->string('hero_badge_top_label')->default('organisations')->after('hero_badge_top_number');
            $table->string('hero_badge_bottom_number')->default('22')->after('hero_badge_top_label');
            $table->string('hero_badge_bottom_label')->default('pharma companies')->after('hero_badge_bottom_number');
        });
    }
};
