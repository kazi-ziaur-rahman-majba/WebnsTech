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
        if (! Schema::hasColumn('career_departments', 'slug')) {
            Schema::table('career_departments', function (Blueprint $table) {
                $table->string('slug')->nullable();
            });
        }

        DB::table('career_departments')->whereNull('slug')->eachById(function ($row) {
            DB::table('career_departments')->where('id', $row->id)->update(['slug' => Str::slug($row->name)]);
        });

        $table = 'career_job_applications';
        $addPrefix = ! Schema::hasColumn($table, 'prefix_id');
        $hasLegacyPost = Schema::hasColumn($table, 'post_id');
        Schema::table($table, function (Blueprint $blueprint) use ($addPrefix, $hasLegacyPost) {
            if ($addPrefix) {
                $blueprint->string('prefix_id')->nullable();
            }
            if ($hasLegacyPost) {
                $blueprint->string('post_id')->nullable()->change();
            }
            $blueprint->string('number')->change();
        });

        // Preserve post_id separately. The job is the source of its prefix.
        DB::table($table)->whereNull('prefix_id')->update([
            'prefix_id' => DB::raw('(select prefix_id from career_job_posts where career_job_posts.id = career_job_applications.career_job_post_id)'),
        ]);
    }

    public function down(): void
    {
        // Retain compatible columns on rollback. Converting phone strings back
        // to integers or dropping existing installation-specific fields loses data.
    }
};
