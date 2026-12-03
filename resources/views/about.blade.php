@extends('layouts.app')

@section('title', 'About — Pinkan Dea Sastri Yuliana')

@section('content')
<div class="space-y-8">

    {{-- 1. HERO PROFIL UTAMA --}}
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-6 md:p-8 shadow-sm">
        <div class="flex flex-col md:flex-row items-center md:items-start gap-6 md:gap-8">
            
            {{-- Avatar Inisial (Bisa diganti tag <img> foto profilmu) --}}
            <img src="{{ asset('images/profile.jpg') }}" alt="Pinkan Dea Sastri Yuliana"
            class="w-28 h-28 md:w-32 md:h-32 rounded-2xl object-cover shrink-0 shadow-md border border-gray-200 dark:border-gray-700">

            {{-- Deskripsi Diri --}}
            <div class="flex-1 text-center md:text-left space-y-3">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-600 dark:text-blue-400 text-xs font-semibold">
                    <span>Informatics Student</span>
                    <span>•</span>
                    <span>Web Developer</span>
                </div>

                <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white">
                    Pinkan Dea Sastri Yuliana
                </h1>

                <p class="text-sm md:text-base text-gray-600 dark:text-gray-300 leading-relaxed">
                    Halo! Saya adalah mahasiswa Teknik Informatika yang memiliki minat besar dalam pengembangan aplikasi web modern, perancangan basis data, dan antarmuka pengguna yang bersih. Melalui website portofolio ini, saya mendokumentasikan berbagai proyek pengembangan sistem berbasis Laravel serta arsip studi kasus perkuliahan.
                </p>

                {{-- Tombol Aksi Cepat --}}
                <div class="pt-2 flex flex-wrap items-center justify-center md:justify-start gap-3">
                    <a href="{{ url('/projects') }}"
                        class="px-5 py-2.5 text-xs font-semibold bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition shadow-sm">
                        Lihat Daftar Project
                    </a>
                    <a href="https://github.com/pinkndea-lyriana/pinkandea-portofolio" target="_blank"
                        class="px-5 py-2.5 text-xs font-semibold bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-700 rounded-xl transition">
                        GitHub Repository
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. APA YANG SAYA KERJAKAN (CORE FOCUS) --}}
    <div>
        <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Fokus Pengembangan</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 rounded-2xl shadow-sm">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold mb-3">
                    01
                </div>
                <h3 class="font-bold text-gray-900 dark:text-white text-base mb-1.5">Backend & Database</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                    Membangun logika aplikasi menggunakan Laravel dan PHP, merancang relasi tabel MySQL, serta menerapkan sistem autentikasi dan pembatasan hak akses pengguna (Admin & User).
                </p>
            </div>

            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 rounded-2xl shadow-sm">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold mb-3">
                    02
                </div>
                <h3 class="font-bold text-gray-900 dark:text-white text-base mb-1.5">Responsive Frontend</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                    Menyusun tampilan antarmuka yang responsif dan nyaman digunakan di berbagai ukuran layar menggunakan Blade Template, Tailwind CSS, dan interaktivitas JavaScript.
                </p>
            </div>

            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 rounded-2xl shadow-sm">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold mb-3">
                    03
                </div>
                <h3 class="font-bold text-gray-900 dark:text-white text-base mb-1.5">Arsip & Version Control</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                    Mengelola riwayat perubahan kode secara terstruktur dengan Git dan GitHub serta mendokumentasikan setiap hasil implementasi aplikasi secara rapi.
                </p>
            </div>
        </div>
    </div>

    {{-- 3. PENDIDIKAN & INFORMASI SINGKAT (2 KOLOM) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Kolom Kiri: Riwayat Pendidikan --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 rounded-2xl shadow-sm space-y-5">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Pendidikan & Perjalanan Belajar</h2>
            
            <div class="relative pl-6 border-l-2 border-blue-500 space-y-6">
                <div>
                    <span class="text-xs font-semibold text-blue-600 dark:text-blue-400">2024 — Sekarang</span>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white mt-0.5">S1 Teknik Informatika</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">NBI: 1462400153 • Kelas D</p>
                    <p class="text-xs text-gray-600 dark:text-gray-300 mt-2 leading-relaxed">
                        Mempelajari pengembangan aplikasi berbasis web, pemrograman berorientasi objek, manajemen basis data relasional, serta rekayasa perangkat lunak.
                    </p>
                </div>

                <div>
                    <span class="text-xs font-semibold text-blue-600 dark:text-blue-400">Proyek Mandiri</span>
                    <h3 class="text-base font-bold text-gray-900 dark:text-white mt-0.5">Pengembangan Sistem Portofolio & Manajemen Arsip</h3>
                    <p class="text-xs text-gray-600 dark:text-gray-300 mt-2 leading-relaxed">
                        Merancang aplikasi web pribadi berbasis Laravel dengan fitur manajemen multi-role, penyimpanan dokumen multi-format, dan kustomisasi tema dinamis.
                    </p>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Biodata Singkat & Minat --}}
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 rounded-2xl shadow-sm flex flex-col justify-between space-y-5">
            <div class="space-y-4">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Informasi Singkat</h2>
                <ul class="space-y-3 text-xs">
                    <li class="flex justify-between border-b border-gray-100 dark:border-gray-800 pb-2">
                        <span class="text-gray-500 dark:text-gray-400">Domisili</span>
                        <span class="font-semibold text-gray-900 dark:text-white">Surabaya, Indonesia</span>
                    </li>
                    <li class="flex justify-between border-b border-gray-100 dark:border-gray-800 pb-2">
                        <span class="text-gray-500 dark:text-gray-400">Fokus Utama</span>
                        <span class="font-semibold text-gray-900 dark:text-white">Full-Stack Web</span>
                    </li>
                    <li class="flex justify-between border-b border-gray-100 dark:border-gray-800 pb-2">
                        <span class="text-gray-500 dark:text-gray-400">Tech Utama</span>
                        <span class="font-semibold text-gray-900 dark:text-white">Laravel, Tailwind, MySQL</span>
                    </li>
                    <li class="flex justify-between pb-1">
                        <span class="text-gray-500 dark:text-gray-400">Status</span>
                        <span class="font-semibold text-emerald-600 dark:text-emerald-400">Terbuka untuk Proyek</span>
                    </li>
                </ul>
            </div>

            <div class="p-3.5 rounded-xl bg-gray-50 dark:bg-gray-800/70 text-xs text-gray-600 dark:text-gray-300 leading-relaxed">
                Tertarik berdiskusi tentang proyek web atau kolaborasi? Silakan hubungi saya melalui halaman <a href="{{ url('/contact') }}" class="font-semibold text-blue-600 dark:text-blue-400 hover:underline">Contact</a>.
            </div>
        </div>

    </div>
</div>
@endsection