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
        // Keep the earliest existing link and repair missing or duplicate links before indexing.
        $posts = DB::table('career_job_posts');
        foreach ((clone $posts)->select('id', 'job_title', 'slug_job_title')->lazyById() as $post) {
            $slug = $post->slug_job_title;
            if (filled($slug) && ! (clone $posts)->where('id', '<', $post->id)->where('slug_job_title', $slug)->exists()) {
                continue;
            }

            $base = substr(Str::slug($post->job_title), 0, 230) ?: 'job';
            $slug = $base;
            $suffix = 2;
            while ((clone $posts)->where('slug_job_title', $slug)->exists()) {
                $slug = $base.'-'.$suffix++;
            }
            (clone $posts)->where('id', $post->id)->update(['slug_job_title' => $slug]);
        }

        Schema::table('career_job_posts', function (Blueprint $table) {
            // MySQL requires an index prefix for the existing TEXT column.
            $column = in_array(DB::getDriverName(), ['mysql', 'mariadb'])
                ? DB::raw('slug_job_title(255)') : 'slug_job_title';
            $table->unique([$column], 'career_job_posts_slug_unique');
        });
    }

    public function down(): void
    {
        Schema::table('career_job_posts', function (Blueprint $table) {
            $table->dropUnique('career_job_posts_slug_unique');
        });
    }
};
