@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="py-8 md:py-14 space-y-16">

    {{-- HERO SECTION --}}
    <div class="max-w-3xl space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300 text-xs font-semibold">
            <span class="w-2 h-2 rounded-full bg-green-500 animate-ping"></span>
            Open to Internship & Junior Web Developer Opportunities
        </div>

        <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight text-gray-900 dark:text-white leading-tight">
            Halo, saya <span class="text-blue-600 dark:text-blue-400">Pinkan Dea Sastri Yuliana</span>
        </h1>

        <p class="text-xl md:text-2xl font-semibold text-gray-600 dark:text-gray-300">
            Fokus di <span id="typingText" class="text-blue-600 dark:text-blue-400 border-r-2 border-blue-600 pr-1"></span>
        </p>

        <p class="text-base text-gray-600 dark:text-gray-400 leading-relaxed">
            Mahasiswa Teknik Informatika yang antusias membangun aplikasi web terstruktur menggunakan Laravel, JavaScript, dan Tailwind CSS. Website ini berfungsi sebagai portofolio karya sekaligus arsip dokumentasi proyek pengembangan perangkat lunak.
        </p>

        <div class="flex flex-wrap gap-4 pt-2">
            <a href="{{ route('projects') }}"
                class="px-6 py-3 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 shadow-md hover:shadow-lg transition">
                Lihat Projects & Laporan
            </a>
            <a href="{{ route('contact') }}"
                class="px-6 py-3 bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 border border-gray-300 dark:border-gray-700 text-sm font-semibold rounded-xl hover:border-blue-600 transition">
                Hubungi Saya
            </a>
        </div>
    </div>

    {{-- 3 KARTU HIGHLIGHT KEAHLIAN --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm">
            <div class="text-blue-600 dark:text-blue-400 font-bold text-lg mb-2">Backend & Database</div>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Perancangan relasi database MySQL, autentikasi multi-role, middleware keamanan, dan pengelolaan file pada Laravel.
            </p>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm">
            <div class="text-blue-600 dark:text-blue-400 font-bold text-lg mb-2">Frontend Interaktif</div>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Antarmuka responsif berbasis Tailwind CSS dengan interaksi DOM JavaScript untuk pencarian instan dan pratinjau media.
            </p>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm">
            <div class="text-blue-600 dark:text-blue-400 font-bold text-lg mb-2">Dokumentasi Terstruktur</div>
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Setiap sistem dilengkapi laporan analisis, rancangan database, serta bukti pengujian fungsional yang terdokumentasi rapi.
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Efek Mengetik Otomatis (Typing Animation)
    const roles = [
        "Full-Stack Web Development",
        "Laravel & PHP Engineering",
        "Frontend UI & JavaScript",
        "Database & System Design"
    ];
    let roleIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    const typingEl = document.getElementById('typingText');

    function typeEffect() {
        const current = roles[roleIndex];
        typingEl.textContent = isDeleting
            ? current.substring(0, charIndex - 1)
            : current.substring(0, charIndex + 1);

        charIndex += isDeleting ? -1 : 1;

        let speed = isDeleting ? 45 : 90;
        if (!isDeleting && charIndex === current.length) {
            speed = 1600;
            isDeleting = true;
        } else if (isDeleting && charIndex === 0) {
            isDeleting = false;
            roleIndex = (roleIndex + 1) % roles.length;
            speed = 400;
        }
        setTimeout(typeEffect, speed);
    }

    typeEffect();
</script>
@endpush