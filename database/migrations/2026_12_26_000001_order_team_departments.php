<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->orderAfterBusiness(['software-development', 'digital-marketing']);
    }

    public function down(): void
    {
        $this->orderAfterBusiness(['digital-marketing', 'software-development']);
    }

    private function orderAfterBusiness(array $following): void
    {
        DB::transaction(function () use ($following) {
            $orders = DB::table('team_departments')->orderBy('sort_order')->orderBy('name')
                ->lockForUpdate()->pluck('sort_order', 'slug');

            if (! $orders->has(['business-development', ...$following])) {
                return;
            }

            $slugs = $orders->except($following)->keys()->all();
            $position = array_search('business-development', $slugs, true) + 1;
            array_splice($slugs, $position, 0, $following);

            foreach ($slugs as $index => $slug) {
                if ((int) $orders[$slug] !== $index + 1) {
                    DB::table('team_departments')->where('slug', $slug)->update(['sort_order' => $index + 1]);
                }
            }
        });
    }
};
