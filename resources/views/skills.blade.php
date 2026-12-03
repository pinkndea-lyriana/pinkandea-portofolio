@extends('layouts.app')

@section('title', 'Skills — Pinkan Dea Sastri Yuliana')

@section('content')
<div class="space-y-8">

    {{-- 1. HEADER & FILTER KATEGORI --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white">
                Technical Skills & Tools
            </h1>
            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                Teknologi, framework, dan perangkat kerja yang saya gunakan dalam pengembangan aplikasi web.
            </p>
        </div>

        {{-- Tombol Filter Kategori --}}
        <div class="flex flex-wrap gap-2" id="skillFilters">
            <button type="button" data-skill-category="all"
                class="skill-filter-btn px-4 py-1.5 text-xs font-semibold rounded-full bg-blue-600 text-white transition">
                Semua
            </button>
            <button type="button" data-skill-category="backend"
                class="skill-filter-btn px-4 py-1.5 text-xs font-semibold rounded-full bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-blue-600 hover:text-white transition">
                Backend & Database
            </button>
            <button type="button" data-skill-category="frontend"
                class="skill-filter-btn px-4 py-1.5 text-xs font-semibold rounded-full bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-blue-600 hover:text-white transition">
                Frontend & UI
            </button>
            <button type="button" data-skill-category="tools"
                class="skill-filter-btn px-4 py-1.5 text-xs font-semibold rounded-full bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-blue-600 hover:text-white transition">
                Tools & Workflow
            </button>
        </div>
    </div>

    {{-- 2. GRID KARTU KEAHLIAN UTAMA --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="skillGrid">

        {{-- BACKEND 1: Laravel --}}
        <div data-skill-category="backend"
            class="skill-card bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 rounded-2xl shadow-sm hover:border-blue-500 transition flex flex-col justify-between space-y-4">
            <div class="space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-lg bg-blue-50 text-blue-600 dark:text-blue-400">
                        Backend
                    </span>
                    <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                        Menengah • Utama
                    </span>
                </div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Laravel (PHP 8)</h2>
                <p class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed">
                    Membangun arsitektur MVC, routing terproteksi, custom Middleware hak akses (Admin & User), validasi form, serta manajemen unggahan file ke public storage.
                </p>
            </div>
            <div class="pt-2 border-t border-gray-100 dark:border-gray-800 flex flex-wrap gap-1.5">
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">Eloquent ORM</span>
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">Middleware</span>
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">Blade</span>
            </div>
        </div>

        {{-- BACKEND 2: MySQL --}}
        <div data-skill-category="backend"
            class="skill-card bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 rounded-2xl shadow-sm hover:border-blue-500 transition flex flex-col justify-between space-y-4">
            <div class="space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-lg bg-blue-50 text-blue-600 dark:text-blue-400">
                        Database
                    </span>
                    <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                        Menengah
                    </span>
                </div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">MySQL & Database Design</h2>
                <p class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed">
                    Merancang struktur tabel relasional, mengelola skema lewat Laravel Migration & Seeder, serta melakukan operasi CRUD dan pencadangan data (.sql).
                </p>
            </div>
            <div class="pt-2 border-t border-gray-100 dark:border-gray-800 flex flex-wrap gap-1.5">
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">Migration</span>
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">Seeder</span>
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">Relasi Tabel</span>
            </div>
        </div>

        {{-- FRONTEND 1: Tailwind CSS --}}
        <div data-skill-category="frontend"
            class="skill-card bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 rounded-2xl shadow-sm hover:border-blue-500 transition flex flex-col justify-between space-y-4">
            <div class="space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-lg bg-blue-50 text-blue-600 dark:text-blue-400">
                        Frontend
                    </span>
                    <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                        Menengah • Utama
                    </span>
                </div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Tailwind CSS</h2>
                <p class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed">
                    Menyusun antarmuka responsif untuk desktop maupun mobile, menerapkan Dark Mode, efek latar kaca (glassmorphism), serta komponen kartu yang rapi.
                </p>
            </div>
            <div class="pt-2 border-t border-gray-100 dark:border-gray-800 flex flex-wrap gap-1.5">
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">Responsive Grid</span>
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">Dark Mode</span>
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">UI Layouting</span>
            </div>
        </div>

        {{-- FRONTEND 2: HTML, CSS & JavaScript --}}
        <div data-skill-category="frontend"
            class="skill-card bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 rounded-2xl shadow-sm hover:border-blue-500 transition flex flex-col justify-between space-y-4">
            <div class="space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-lg bg-blue-50 text-blue-600 dark:text-blue-400">
                        Frontend
                    </span>
                    <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                        Menengah
                    </span>
                </div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">HTML5, CSS3 & JavaScript</h2>
                <p class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed">
                    Membangun interaktivitas halaman seperti live search, filter kategori instan, preview gambar sebelum upload, modal pop-up, dan penyimpanan tema di localStorage.
                </p>
            </div>
            <div class="pt-2 border-t border-gray-100 dark:border-gray-800 flex flex-wrap gap-1.5">
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">DOM Manipulation</span>
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">CSS Variables</span>
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">LocalStorage</span>
            </div>
        </div>

        {{-- TOOLS 1: Git & GitHub --}}
        <div data-skill-category="tools"
            class="skill-card bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 rounded-2xl shadow-sm hover:border-blue-500 transition flex flex-col justify-between space-y-4">
            <div class="space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-lg bg-blue-50 text-blue-600 dark:text-blue-400">
                        Version Control
                    </span>
                    <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                        Aktif Digunakan
                    </span>
                </div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Git & GitHub</h2>
                <p class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed">
                    Mengelola riwayat versi kode proyek, melakukan commit perubahan fitur secara berkala, mengatur .gitignore, serta memublikasikan repository portofolio.
                </p>
            </div>
            <div class="pt-2 border-t border-gray-100 dark:border-gray-800 flex flex-wrap gap-1.5">
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">Repository</span>
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">Commit & Push</span>
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">Dokumentasi</span>
            </div>
        </div>

        {{-- TOOLS 2: Laragon, VS Code & Database Tools --}}
        <div data-skill-category="tools"
            class="skill-card bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 rounded-2xl shadow-sm hover:border-blue-500 transition flex flex-col justify-between space-y-4">
            <div class="space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-lg bg-blue-50 text-blue-600 dark:text-blue-400">
                        Environment
                    </span>
                    <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                        Aktif Digunakan
                    </span>
                </div>
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Laragon, Composer & CLI</h2>
                <p class="text-xs text-gray-600 dark:text-gray-300 leading-relaxed">
                    Mengoperasikan local web server Apache & MySQL, mengelola paket dependensi PHP via Composer, menjalankan perintah Artisan, serta inspeksi data di HeidiSQL.
                </p>
            </div>
            <div class="pt-2 border-t border-gray-100 dark:border-gray-800 flex flex-wrap gap-1.5">
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">Artisan CLI</span>
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">Composer</span>
                <span class="px-2 py-0.5 text-[11px] rounded bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300">HeidiSQL</span>
            </div>
        </div>

    </div>

    {{-- 3. ALUR KERJA & CARA BELAJAR (RINGKASAN IMPLEMENTASI) --}}
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 rounded-2xl shadow-sm">
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Alur Kerja Pengembangan Aplikasi</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
            <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800/70 space-y-1.5">
                <span class="font-bold text-blue-600 dark:text-blue-400">1. Perancangan Data</span>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">Menentukan struktur tabel database, tipe kolom, serta relasi antar entitas menggunakan migration.</p>
            </div>
            <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800/70 space-y-1.5">
                <span class="font-bold text-blue-600 dark:text-blue-400">2. Logika & Keamanan</span>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">Menulis controller, validasi input file, serta proteksi route dengan autentikasi dan role middleware.</p>
            </div>
            <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800/70 space-y-1.5">
                <span class="font-bold text-blue-600 dark:text-blue-400">3. Antarmuka Responsif</span>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">Merancang tampilan Blade & Tailwind CSS yang nyaman dibaca di berbagai mode warna dan perangkat.</p>
            </div>
            <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800/70 space-y-1.5">
                <span class="font-bold text-blue-600 dark:text-blue-400">4. Pengujian & Arsip</span>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">Menguji setiap alur fitur secara menyeluruh lalu menyimpan pembaruan kode ke GitHub.</p>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    const skillButtons = document.querySelectorAll('.skill-filter-btn');
    const skillCards = document.querySelectorAll('.skill-card');

    skillButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            skillButtons.forEach(b => {
                b.classList.remove('bg-blue-600', 'text-white');
                b.classList.add('bg-gray-200', 'dark:bg-gray-800', 'text-gray-700', 'dark:text-gray-300');
            });

            this.classList.remove('bg-gray-200', 'dark:bg-gray-800', 'text-gray-700', 'dark:text-gray-300');
            this.classList.add('bg-blue-600', 'text-white');

            const selected = this.getAttribute('data-skill-category');
            skillCards.forEach(card => {
                const match = selected === 'all' || card.getAttribute('data-skill-category') === selected;
                card.style.display = match ? 'flex' : 'none';
            });
        });
    });
</script>
@endpush