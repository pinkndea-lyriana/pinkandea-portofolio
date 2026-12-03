@extends('layouts.app')

@section('title', 'Skills — Pinkan Dea Sastri Yuliana')

@section('content')
@php
    $skillsCatalog = [
        'laravel' => [
            'title' => 'Laravel (PHP 8)',
            'subtitle' => 'Backend Framework • Arsitektur MVC',
            'level' => '85% • Utama',
            'summary' => 'Membangun aplikasi web terstruktur berbasis MVC, autentikasi multi-role, proteksi route menggunakan custom Middleware, validasi upload file multi-format, serta manajemen public storage.',
            'highlights' => [
                'Memisahkan hak akses Guest, User, dan Admin melalui custom Role Middleware.',
                'Mengelola CRUD data proyek beserta validasi keamanan ekstensi & ukuran file.',
                'Menyusun templating dinamis dengan Blade dan Eloquent ORM.'
            ],
            'tags' => ['Eloquent ORM', 'Role Middleware', 'Blade Template', 'File Storage'],
        ],
        'mysql' => [
            'title' => 'MySQL & Database Design',
            'subtitle' => 'Relational Database Management',
            'level' => '80% • Menengah',
            'summary' => 'Merancang skema tabel relasional, mengelola perubahan struktur database secara terukur melalui Migration & Seeder, serta melakukan ekspor-impor cadangan data (.sql).',
            'highlights' => [
                'Mendesain tabel users dan projects beserta kolom metadata proyek & lampiran.',
                'Menggunakan Laravel Migration & Seeder untuk inisialisasi akun serta data awal.',
                'Melakukan backup dan pemulihan database melalui HeidiSQL dan mysqldump.'
            ],
            'tags' => ['Migration', 'Seeder', 'Relasi Tabel', 'SQL Backup'],
        ],
        'html_js' => [
            'title' => 'HTML5, CSS3 & JavaScript',
            'subtitle' => 'Client-Side Interactivity & DOM',
            'level' => '80% • Menengah',
            'summary' => 'Membangun interaksi antarmuka secara langsung di browser tanpa reload halaman, termasuk pencarian instan, filter kategori, modal pop-up, dan penyimpanan preferensi tema.',
            'highlights' => [
                'Membuat fitur Live Search dan filter kategori multi-kriteria secara real-time.',
                'Membangun panel kustomisasi tema (Appearance) berbasis CSS Variables & localStorage.',
                'Menambahkan validasi ukuran file dan pratinjau gambar instan sebelum form dikirim.'
            ],
            'tags' => ['DOM JS', 'CSS Variables', 'LocalStorage', 'Live Filter'],
        ],
        'tailwind' => [
            'title' => 'Tailwind CSS & UI Design',
            'subtitle' => 'Utility-First CSS • Responsive System',
            'level' => '85% • Utama',
            'summary' => 'Merancang antarmuka modern yang adaptif di layar ponsel maupun desktop, mendukung mode Light/Dark dinamis, efek kaca buram (glassmorphism), dan tata letak Bento Grid.',
            'highlights' => [
                'Menyusun layout responsif dengan breakpoint grid yang rapi di mobile hingga desktop.',
                'Mengintegrasikan sistem warna aksen dinamis yang sinkron di seluruh halaman.',
                'Menerapkan hierarki visual kartu, shadow, dan kontras teks yang nyaman dibaca.'
            ],
            'tags' => ['Responsive Grid', 'Dark Mode', 'Glassmorphism', 'Bento Layout'],
        ],
        'git' => [
            'title' => 'Git & GitHub',
            'subtitle' => 'Version Control & Repository Management',
            'level' => 'Aktif Digunakan',
            'summary' => 'Mengelola riwayat versi kode proyek secara terstruktur, mengatur pengecualian file sensitif melalui .gitignore, dan memublikasikan repository portofolio.',
            'highlights' => [
                'Melakukan pencatatan perubahan fitur secara berkala dengan commit yang terstruktur.',
                'Menjaga keamanan kredensial dengan mengecualikan file .env dan vendor dari repository.',
                'Mendokumentasikan struktur proyek secara rapi di repository GitHub.'
            ],
            'tags' => ['Repository', 'Commit & Push', '.gitignore', 'Dokumentasi'],
        ],
        'laragon' => [
            'title' => 'Laragon, Composer & CLI',
            'subtitle' => 'Local Development Environment',
            'level' => 'Aktif Digunakan',
            'summary' => 'Mengoperasikan lingkungan pengembangan lokal Apache & MySQL, mengelola dependensi PHP via Composer, serta menjalankan perintah Artisan CLI.',
            'highlights' => [
                'Mengonfigurasi virtual host lokal, PHP settings, dan storage symlink Laravel.',
                'Mengelola paket library PHP menggunakan Composer.',
                'Menggunakan Artisan CLI & Tinker untuk migrasi, seeding, dan pemeliharaan sistem.'
            ],
            'tags' => ['Artisan CLI', 'Composer', 'HeidiSQL', 'Local Server'],
        ],
    ];
@endphp

<div class="space-y-8">

    {{-- 1. HEADER, RINGKASAN & FILTER KATEGORI --}}
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-6 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-1.5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-600 dark:text-blue-400 text-xs font-semibold">
                    <span>Full-Stack Web Development</span>
                    <span>•</span>
                    <span>Klik kartu untuk rincian teknis</span>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white">
                    Technical Skills & Tools
                </h1>
                <p class="text-sm text-gray-600 dark:text-gray-300 max-w-2xl">
                    Kombinasi teknologi backend, antarmuka responsif, dan alur kerja pengembangan yang saya terapkan dalam membangun aplikasi web.
                </p>
            </div>

            {{-- Tombol Filter Kategori --}}
            <div class="flex flex-wrap gap-2" id="skillFilters">
                <button type="button" data-skill-category="all"
                    class="skill-filter-btn px-4 py-2 text-xs font-semibold rounded-xl bg-blue-600 text-white transition">
                    Semua
                </button>
                <button type="button" data-skill-category="backend"
                    class="skill-filter-btn px-4 py-2 text-xs font-semibold rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-blue-600 hover:text-white transition">
                    Backend & Database
                </button>
                <button type="button" data-skill-category="frontend"
                    class="skill-filter-btn px-4 py-2 text-xs font-semibold rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-blue-600 hover:text-white transition">
                    Frontend & UI
                </button>
                <button type="button" data-skill-category="tools"
                    class="skill-filter-btn px-4 py-2 text-xs font-semibold rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-blue-600 hover:text-white transition">
                    Tools & Workflow
                </button>
            </div>
        </div>
    </div>

    {{-- 2. ALTERNATING BENTO GRID KEAHLIAN --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5" id="skillGrid">

        {{-- ROW 1 KIRI (7 KOLOM): Laravel --}}
        <div data-skill-category="backend" onclick="openSkillModal('laravel')"
            class="skill-card group cursor-pointer lg:col-span-7 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 rounded-2xl shadow-sm hover:-translate-y-1 hover:border-blue-500 transition-all duration-200 flex flex-col justify-between space-y-5">
            <div class="space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-lg font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition">Laravel (PHP 8)</h2>
                                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-md bg-blue-600 text-white">Core</span>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Backend Framework • Arsitektur MVC</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold text-blue-600 dark:text-blue-400 shrink-0">85%</span>
                </div>

                <div class="w-full h-1.5 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-600 rounded-full" style="width: 85%"></div>
                </div>

                <p class="text-xs md:text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Membangun sistem web terstruktur dengan arsitektur MVC, proteksi route menggunakan custom Role Middleware (Admin & User), validasi multi-format file upload, serta pengelolaan public storage.
                </p>
            </div>

            <div class="pt-3 border-t border-gray-100 dark:border-gray-800 flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap gap-1.5">
                    @foreach($skillsCatalog['laravel']['tags'] as $tag)
                        <span class="px-2.5 py-1 text-[11px] font-medium rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">{{ $tag }}</span>
                    @endforeach
                </div>
                <span class="text-xs font-semibold text-blue-600 dark:text-blue-400">Rincian →</span>
            </div>
        </div>

        {{-- ROW 1 KANAN (5 KOLOM): MySQL --}}
        <div data-skill-category="backend" onclick="openSkillModal('mysql')"
            class="skill-card group cursor-pointer lg:col-span-5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 rounded-2xl shadow-sm hover:-translate-y-1 hover:border-blue-500 transition-all duration-200 flex flex-col justify-between space-y-5">
            <div class="space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                                <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path>
                                <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition">MySQL & Database</h2>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Relational Database</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold text-blue-600 dark:text-blue-400 shrink-0">80%</span>
                </div>

                <div class="w-full h-1.5 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-600 rounded-full" style="width: 80%"></div>
                </div>

                <p class="text-xs md:text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Merancang struktur tabel relasional, mengelola versi skema lewat Laravel Migration & Seeder, serta melakukan operasi CRUD dan ekspor cadangan data (.sql).
                </p>
            </div>

            <div class="pt-3 border-t border-gray-100 dark:border-gray-800 flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap gap-1.5">
                    @foreach($skillsCatalog['mysql']['tags'] as $tag)
                        <span class="px-2.5 py-1 text-[11px] font-medium rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">{{ $tag }}</span>
                    @endforeach
                </div>
                <span class="text-xs font-semibold text-blue-600 dark:text-blue-400">Rincian →</span>
            </div>
        </div>

        {{-- ROW 2 KIRI (5 KOLOM): HTML, CSS & JS --}}
        <div data-skill-category="frontend" onclick="openSkillModal('html_js')"
            class="skill-card group cursor-pointer lg:col-span-5 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 rounded-2xl shadow-sm hover:-translate-y-1 hover:border-blue-500 transition-all duration-200 flex flex-col justify-between space-y-5">
            <div class="space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <polyline points="16 18 22 12 16 6"></polyline>
                                <polyline points="8 6 2 12 8 18"></polyline>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition">HTML, CSS & JS</h2>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Client-Side Interactivity</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold text-blue-600 dark:text-blue-400 shrink-0">80%</span>
                </div>

                <div class="w-full h-1.5 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-600 rounded-full" style="width: 80%"></div>
                </div>

                <p class="text-xs md:text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Membangun interaktivitas halaman seperti live search, filter kategori instan, pratinjau gambar sebelum upload, modal pop-up, dan penyimpanan preferensi di localStorage.
                </p>
            </div>

            <div class="pt-3 border-t border-gray-100 dark:border-gray-800 flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap gap-1.5">
                    @foreach($skillsCatalog['html_js']['tags'] as $tag)
                        <span class="px-2.5 py-1 text-[11px] font-medium rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">{{ $tag }}</span>
                    @endforeach
                </div>
                <span class="text-xs font-semibold text-blue-600 dark:text-blue-400">Rincian →</span>
            </div>
        </div>

        {{-- ROW 2 KANAN (7 KOLOM): Tailwind CSS --}}
        <div data-skill-category="frontend" onclick="openSkillModal('tailwind')"
            class="skill-card group cursor-pointer lg:col-span-7 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 rounded-2xl shadow-sm hover:-translate-y-1 hover:border-blue-500 transition-all duration-200 flex flex-col justify-between space-y-5">
            <div class="space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3.5">
                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-lg font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition">Tailwind CSS & UI Design</h2>
                                <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-md bg-blue-600 text-white">Core</span>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Utility-First CSS • Responsive System</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold text-blue-600 dark:text-blue-400 shrink-0">85%</span>
                </div>

                <div class="w-full h-1.5 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-600 rounded-full" style="width: 85%"></div>
                </div>

                <p class="text-xs md:text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Merancang antarmuka modern yang adaptif di layar mobile maupun desktop, mendukung mode Light/Dark dinamis, efek kaca buram (glassmorphism), serta tata letak Bento Grid yang bersih.
                </p>
            </div>

            <div class="pt-3 border-t border-gray-100 dark:border-gray-800 flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap gap-1.5">
                    @foreach($skillsCatalog['tailwind']['tags'] as $tag)
                        <span class="px-2.5 py-1 text-[11px] font-medium rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">{{ $tag }}</span>
                    @endforeach
                </div>
                <span class="text-xs font-semibold text-blue-600 dark:text-blue-400">Rincian →</span>
            </div>
        </div>

        {{-- ROW 3 KIRI (6 KOLOM): Git & GitHub --}}
        <div data-skill-category="tools" onclick="openSkillModal('git')"
            class="skill-card group cursor-pointer lg:col-span-6 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 rounded-2xl shadow-sm hover:-translate-y-1 hover:border-blue-500 transition-all duration-200 flex flex-col justify-between space-y-4">
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="18" cy="18" r="3"></circle>
                                <circle cx="6" cy="6" r="3"></circle>
                                <path d="M13 6h3a2 2 0 012 2v7"></path>
                                <line x1="6" y1="9" x2="6" y2="21"></line>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition">Git & GitHub</h2>
                            <p class="text-[11px] text-gray-500 dark:text-gray-400">Version Control & Collaboration</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-blue-50 text-blue-600 dark:text-blue-400">
                        Aktif Digunakan
                    </span>
                </div>

                <p class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed">
                    Mengelola riwayat versi kode proyek, melakukan commit perubahan fitur secara berkala, mengatur .gitignore, serta memublikasikan repository portofolio.
                </p>
            </div>

            <div class="pt-3 border-t border-gray-100 dark:border-gray-800 flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap gap-1.5">
                    @foreach($skillsCatalog['git']['tags'] as $tag)
                        <span class="px-2.5 py-1 text-[11px] font-medium rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">{{ $tag }}</span>
                    @endforeach
                </div>
                <span class="text-xs font-semibold text-blue-600 dark:text-blue-400">Rincian →</span>
            </div>
        </div>

        {{-- ROW 3 KANAN (6 KOLOM): Laragon, Composer & CLI --}}
        <div data-skill-category="tools" onclick="openSkillModal('laragon')"
            class="skill-card group cursor-pointer lg:col-span-6 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 rounded-2xl shadow-sm hover:-translate-y-1 hover:border-blue-500 transition-all duration-200 flex flex-col justify-between space-y-4">
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <polyline points="4 17 10 11 4 5"></polyline>
                                <line x1="12" y1="19" x2="20" y2="19"></line>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition">Laragon, Composer & CLI</h2>
                            <p class="text-[11px] text-gray-500 dark:text-gray-400">Local Development Environment</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full bg-blue-50 text-blue-600 dark:text-blue-400">
                        Aktif Digunakan
                    </span>
                </div>

                <p class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed">
                    Mengoperasikan local web server Apache & MySQL, mengelola paket dependensi PHP via Composer, menjalankan perintah Artisan, serta inspeksi data di HeidiSQL.
                </p>
            </div>

            <div class="pt-3 border-t border-gray-100 dark:border-gray-800 flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap gap-1.5">
                    @foreach($skillsCatalog['laragon']['tags'] as $tag)
                        <span class="px-2.5 py-1 text-[11px] font-medium rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">{{ $tag }}</span>
                    @endforeach
                </div>
                <span class="text-xs font-semibold text-blue-600 dark:text-blue-400">Rincian →</span>
            </div>
        </div>

    </div>

    {{-- 3. ALUR KERJA MODEL CONNECTED STEPPER --}}
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 md:p-7 rounded-2xl shadow-sm">
        <div class="mb-6">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Alur Kerja Pengembangan Aplikasi</h2>
            <p class="text-xs text-gray-500 dark:text-gray-400">Tahapan standar yang saya terapkan dari perancangan hingga publikasi proyek.</p>
        </div>

        <div class="relative grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="hidden lg:block absolute top-4 left-6 right-6 h-0.5 bg-gray-200 dark:bg-gray-800 z-0"></div>

            <div class="relative z-10 space-y-2.5">
                <div class="w-8 h-8 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shadow-sm ring-4 ring-white dark:ring-gray-900">1</div>
                <h3 class="text-sm font-bold text-gray-900 dark:text-white">Perancangan Data</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed">Menentukan struktur tabel database, tipe kolom, serta relasi antar entitas menggunakan migration.</p>
            </div>

            <div class="relative z-10 space-y-2.5">
                <div class="w-8 h-8 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shadow-sm ring-4 ring-white dark:ring-gray-900">2</div>
                <h3 class="text-sm font-bold text-gray-900 dark:text-white">Logika & Keamanan</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed">Menulis controller, validasi input file, serta proteksi route dengan autentikasi dan role middleware.</p>
            </div>

            <div class="relative z-10 space-y-2.5">
                <div class="w-8 h-8 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shadow-sm ring-4 ring-white dark:ring-gray-900">3</div>
                <h3 class="text-sm font-bold text-gray-900 dark:text-white">Antarmuka Responsif</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed">Merancang tampilan Blade & Tailwind CSS yang nyaman dibaca di berbagai mode warna dan perangkat.</p>
            </div>

            <div class="relative z-10 space-y-2.5">
                <div class="w-8 h-8 rounded-full bg-blue-600 text-white text-xs font-bold flex items-center justify-center shadow-sm ring-4 ring-white dark:ring-gray-900">4</div>
                <h3 class="text-sm font-bold text-gray-900 dark:text-white">Pengujian & Arsip</h3>
                <p class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed">Menguji setiap alur fitur secara menyeluruh lalu menyimpan pembaruan kode ke GitHub.</p>
            </div>
        </div>
    </div>

</div>

{{-- MODAL DETAIL SKILL MANDIRI (TANPA REDIRECT) --}}
<div id="skillModal" onclick="if(event.target === this) closeSkillModal()"
    class="fixed inset-0 z-50 hidden bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 max-w-lg w-full rounded-2xl p-6 shadow-2xl space-y-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <span id="skillModalLevel" class="inline-block px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-blue-50 text-blue-600 dark:text-blue-400 mb-1"></span>
                <h3 id="skillModalTitle" class="text-xl font-bold text-gray-900 dark:text-white"></h3>
                <p id="skillModalSubtitle" class="text-xs text-gray-500 dark:text-gray-400"></p>
            </div>
            <button type="button" onclick="closeSkillModal()"
                class="p-1.5 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 transition">✕</button>
        </div>

        <p id="skillModalSummary" class="text-xs md:text-sm text-gray-600 dark:text-gray-300 leading-relaxed"></p>

        <div class="pt-2 border-t border-gray-100 dark:border-gray-800">
            <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">Penerapan Teknis</h4>
            <ul id="skillModalHighlights" class="space-y-2 text-xs text-gray-700 dark:text-gray-300 list-disc pl-4"></ul>
        </div>

        <div class="pt-2 border-t border-gray-100 dark:border-gray-800">
            <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-2">Kompetensi Utama</h4>
            <div id="skillModalTags" class="flex flex-wrap gap-1.5"></div>
        </div>

        <div class="pt-3 flex justify-end border-t border-gray-100 dark:border-gray-800">
            <button type="button" onclick="closeSkillModal()"
                class="px-5 py-2 text-xs font-semibold bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition">
                Tutup
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const skillsCatalog = @json($skillsCatalog);

    // Filter Kategori
    const skillButtons = document.querySelectorAll('.skill-filter-btn');
    const skillCards = document.querySelectorAll('.skill-card');

    skillButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            skillButtons.forEach(b => {
                b.classList.remove('bg-blue-600', 'text-white');
                b.classList.add('bg-gray-100', 'dark:bg-gray-800', 'text-gray-700', 'dark:text-gray-300');
            });

            this.classList.remove('bg-gray-100', 'dark:bg-gray-800', 'text-gray-700', 'dark:text-gray-300');
            this.classList.add('bg-blue-600', 'text-white');

            const selected = this.getAttribute('data-skill-category');
            skillCards.forEach(card => {
                const match = selected === 'all' || card.getAttribute('data-skill-category') === selected;
                card.style.display = match ? 'flex' : 'none';
            });
        });
    });

    // Buka & Tutup Modal Detail Skill
    function openSkillModal(key) {
        const data = skillsCatalog[key];
        if (!data) return;

        document.getElementById('skillModalTitle').textContent = data.title;
        document.getElementById('skillModalSubtitle').textContent = data.subtitle;
        document.getElementById('skillModalLevel').textContent = data.level;
        document.getElementById('skillModalSummary').textContent = data.summary;

        document.getElementById('skillModalHighlights').innerHTML = data.highlights
            .map(item => `<li>${item}</li>`)
            .join('');

        document.getElementById('skillModalTags').innerHTML = data.tags
            .map(tag => `<span class="px-2.5 py-1 text-[11px] font-medium rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">${tag}</span>`)
            .join('');

        document.getElementById('skillModal').classList.remove('hidden');
    }

    function closeSkillModal() {
        document.getElementById('skillModal').classList.add('hidden');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeSkillModal();
    });
</script>
@endpush