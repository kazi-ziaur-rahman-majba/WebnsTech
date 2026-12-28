<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function hasIndex(string $table, string $indexName): bool
    {
        return collect(Schema::getIndexes($table))
            ->contains(fn (array $index) => ($index['name'] ?? null) === $indexName);
    }

    private function addIndex(string $table, array $columns, string $indexName): void
    {
        if (! Schema::hasTable($table) || $this->hasIndex($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($columns, $indexName) {
            $blueprint->index($columns, $indexName);
        });
    }

    private function addPrefixIndex(string $table, string $column, int $length, string $indexName): void
    {
        if (! Schema::hasTable($table) || $this->hasIndex($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($column, $length, $indexName) {
            if (DB::getDriverName() === 'sqlite') {
                $blueprint->index($column, $indexName);
            } else {
                // MySQL requires a prefix length when indexing TEXT columns.
                $blueprint->rawIndex("`{$column}`({$length})", $indexName);
            }
        });
    }

    private function dropIndex(string $table, string $indexName): void
    {
        if (! Schema::hasTable($table) || ! $this->hasIndex($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($indexName) {
            $blueprint->dropIndex($indexName);
        });
    }

    public function up(): void
    {
        $this->addIndex('software', ['status', 'id'], 'idx_software_status_id');
        $this->addPrefixIndex('software', 'software_slug', 191, 'idx_software_slug');

        $this->addIndex('blogs', ['status', 'created_at', 'id'], 'idx_blogs_status_created_id');
        $this->addIndex('blogs', ['category_id'], 'idx_blogs_category_id');
        $this->addPrefixIndex('blogs', 'slug', 191, 'idx_blogs_slug');

        $this->addIndex('clients', ['status', 'id'], 'idx_clients_status_id');

        $this->addIndex('events', ['status'], 'idx_events_status');
        $this->addPrefixIndex('events', 'event_slug', 191, 'idx_events_slug');

        $this->addIndex('team_members', ['status', 'sort_order'], 'idx_team_members_status_sort');

        $this->addIndex('career_job_posts', ['status', 'deadline', 'created_at'], 'idx_career_jobs_status_deadline');
        $this->addIndex('career_job_posts', ['career_department_id'], 'idx_career_jobs_dept_id');

        $this->addIndex('pop_ups', ['status'], 'idx_pop_ups_status');
        $this->addIndex('pop_multiples', ['status'], 'idx_pop_multiples_status');

        $this->addIndex('home_sections', ['status', 'sort_order'], 'idx_home_sections_status_sort');
        $this->addIndex('page_seos', ['status', 'route_name'], 'idx_page_seos_status_route');
    }

    public function down(): void
    {
        $this->dropIndex('software', 'idx_software_status_id');
        $this->dropIndex('software', 'idx_software_slug');

        $this->dropIndex('blogs', 'idx_blogs_status_created_id');
        $this->dropIndex('blogs', 'idx_blogs_category_id');
        $this->dropIndex('blogs', 'idx_blogs_slug');

        $this->dropIndex('clients', 'idx_clients_status_id');

        $this->dropIndex('events', 'idx_events_status');
        $this->dropIndex('events', 'idx_events_slug');

        $this->dropIndex('team_members', 'idx_team_members_status_sort');

        $this->dropIndex('career_job_posts', 'idx_career_jobs_status_deadline');
        $this->dropIndex('career_job_posts', 'idx_career_jobs_dept_id');

        $this->dropIndex('pop_ups', 'idx_pop_ups_status');
        $this->dropIndex('pop_multiples', 'idx_pop_multiples_status');

        $this->dropIndex('home_sections', 'idx_home_sections_status_sort');
        $this->dropIndex('page_seos', 'idx_page_seos_status_route');
    }
};
