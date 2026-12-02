<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        Skill::create(['name' => 'PHP', 'level' => 70]);
        Skill::create(['name' => 'Laravel', 'level' => 60]);
        Skill::create(['name' => 'JavaScript', 'level' => 55]);
        Skill::create(['name' => 'MySQL', 'level' => 65]);
    }
}