<?php

namespace Database\Seeders;

use App\Models\Admin\Team\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['Tahmina Akther', 'Chairman', 'Board of Directors', 'company/images/section/team/chairman.jpg', 1],
            ['Md. Ibrahim', 'Managing Director', 'Board of Directors', 'company/images/section/team/ibrahim_md.jpg', 2],
            ['Kamal', 'Software Developer', 'Software Development', 'company/images/section/team/kamal.jpg', 1],
            ['Rasel', 'Software Developer', 'Software Development', 'company/images/section/team/rasel.jpg', 2],
            ['Maruf', 'Software Developer', 'Software Development', 'company/images/section/team/maruf.jpg', 3],
            ['Arif', 'Software Developer', 'Software Development', 'company/images/section/team/arif.jpg', 4],
            ['Kazi Ziaur Rahman Majba', 'Frontend Developer', 'Software Development', 'company/images/section/team/kazi-ziaur-rahman-majba-team-clean.webp', 5],
            ['Majba', 'Software Engineer', 'Software Development', 'company/images/section/team/majba.webp', 6],
            ['Ibrahim Khalil', 'Support Engineer', 'Management', 'company/images/section/team/Ibrahim_Khalil.jpg', 1],
            ['Kashif', 'Support Engineer', 'Business Development', 'company/images/section/team/Kashif.jpg', 1],
            ['Iqubal', 'Executive', 'Digital Marketing', 'company/images/section/team/Iqubal.jpg', 1],
            ['Theo', 'Support Engineer', 'Management', 'company/images/section/team/theo.jpg', 2],
        ];

        foreach ($members as $m) {
            TeamMember::firstOrCreate(
                ['name' => $m[0]],
                [
                    'designation' => $m[1],
                    'department' => $m[2],
                    'image' => $m[3],
                    'sort_order' => $m[4],
                    'status' => 'active',
                ]
            );
        }
    }
}
