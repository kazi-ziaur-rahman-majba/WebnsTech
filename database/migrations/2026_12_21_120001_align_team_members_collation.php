<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('team_members') && DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `team_members` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        }
        if (Schema::hasTable('team_departments') && DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE `team_departments` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        }
    }

    public function down(): void
    {
        // Collation alignment is safe to keep on rollback
    }
};
