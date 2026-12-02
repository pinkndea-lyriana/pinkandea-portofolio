<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::create([
            'title' => 'Aplikasi Toko Online',
            'description' => 'Website toko sederhana dengan keranjang belanja.',
            'tech_stack' => 'Laravel, MySQL, Tailwind',
        ]);

        Project::create([
            'title' => 'Sistem Absensi',
            'description' => 'Pencatatan kehadiran mahasiswa berbasis web.',
            'tech_stack' => 'PHP, MySQL, Bootstrap',
        ]);

        Project::create([
            'title' => 'Portfolio Pribadi',
            'description' => 'Website profil untuk menampilkan karya.',
            'tech_stack' => 'HTML, CSS, JavaScript',
        ]);

        project::create([
            'title' => 'perject kerja',
            'description' => 'web ui/ux developer.',
            'tech_stack' => 'HTML, CSS, JavaScript',
        ]);
    }
}