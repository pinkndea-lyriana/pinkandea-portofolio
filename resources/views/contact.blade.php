@extends('layouts.app')

@section('title', 'Contact — Pinkan Dea Sastri Yuliana')

@section('content')
<div class="space-y-8">

    {{-- 1. HEADER HALAMAN --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white">
                Contact & Socials
            </h1>
            <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">
                Hubungi saya langsung melalui email, media sosial, atau kirim pesan cepat melalui formulir di bawah.
            </p>
        </div>

        <div class="inline-flex items-center gap-2 self-start md:self-auto px-3.5 py-1.5 rounded-full bg-emerald-50 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300 text-xs font-semibold">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>Terbuka untuk Diskusi & Proyek</span>
        </div>
    </div>

    {{-- 2. GRID UTAMA: KARTU KONTAK LANGSUNG (KIRI) + FORM PESAN CEPAT (KANAN) --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- KOLOM KIRI (3 Bagian): Daftar Kontak yang Bisa Langsung Diklik --}}
        <div class="lg:col-span-3 space-y-4">

            {{-- Kartu Email + Tombol Copy --}}
            <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 rounded-2xl shadow-sm hover:border-blue-500 transition flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <a href="mailto:pinkandhea108@email.com" class="flex items-center gap-4 group flex-1">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Email Utama</span>
                        <p class="text-sm md:text-base font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 truncate">
                            pinkandhea108@email.com
                        </p>
                        <span class="text-[11px] text-blue-600 dark:text-blue-400">Klik untuk buka aplikasi Email →</span>
                    </div>
                </a>

                <button type="button" onclick="copyEmail()" id="copyEmailBtn"
                    class="self-start sm:self-center px-3.5 py-2 text-xs font-semibold rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-200 hover:bg-blue-600 hover:text-white transition shrink-0">
                    Salin Email
                </button>
            </div>

            {{-- KARTU LINKEDIN --}}
            <a href="https://www.linkedin.com/in/username-linkedin-kamu" target="_blank" rel="noopener noreferrer"
                class="group bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 rounded-2xl shadow-sm hover:-translate-y-1 hover:border-blue-500 transition-all duration-200 flex items-start gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-base font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition">
                            LinkedIn
                        </h3>
                        <span class="text-xs font-semibold text-blue-600 dark:text-blue-400">Kunjungi →</span>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Pinkan Dea Sastri Yuliana</p>
                    <p class="text-xs text-gray-600 dark:text-gray-300 mt-2">
                        Terhubung untuk peluang magang, kolaborasi proyek web, maupun jaringan profesional.
                    </p>
                </div>
            </a>

            {{-- Kartu GitHub --}}
            <a href="https://github.com/pinkndea-lyriana" target="_blank" rel="noopener noreferrer"
                class="block bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 rounded-2xl shadow-sm hover:border-blue-500 transition group">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" />
                            </svg>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">GitHub Portfolio</span>
                            <p class="text-sm md:text-base font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">
                                github.com/pinkndea-lyriana
                            </p>
                            <span class="text-[11px] text-gray-500 dark:text-gray-400">Lihat source code & repository proyek</span>
                        </div>
                    </div>
                    <span class="text-xs font-semibold text-blue-600 dark:text-blue-400 group-hover:translate-x-1 transition-transform">
                        Buka →
                    </span>
                </div>
            </a>

            {{-- Kartu Universitas / Lokasi --}}
            <a href="https://maps.google.com/?q=Universitas+17+Agustus+1945+Surabaya" target="_blank" rel="noopener noreferrer"
                class="block bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 rounded-2xl shadow-sm hover:border-blue-500 transition group">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <span class="text-xs font-semibold text-gray-500 dark:text-gray-400">Universitas & Lokasi</span>
                            <p class="text-sm md:text-base font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">
                                Universitas 17 Agustus 1945 Surabaya
                            </p>
                            <span class="text-[11px] text-gray-500 dark:text-gray-400">Surabaya, Jawa Timur • Lihat di Google Maps</span>
                        </div>
                    </div>
                    <span class="text-xs font-semibold text-blue-600 dark:text-blue-400 group-hover:translate-x-1 transition-transform">
                        Maps →
                    </span>
                </div>
            </a>

        </div>

        {{-- KOLOM KANAN (2 Bagian): Form Kirim Pesan Cepat --}}
        <div class="lg:col-span-2 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 rounded-2xl shadow-sm flex flex-col justify-between">
            <div class="space-y-4">
                <div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Kirim Pesan Cepat</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                        Tulis pesan di bawah untuk langsung membuka draf email siap kirim.
                    </p>
                </div>

                <form id="quickContactForm" class="space-y-3.5">
                    <div>
                        <label class="block text-xs font-semibold mb-1 text-gray-700 dark:text-gray-300">Nama Anda *</label>
                        <input type="text" id="senderName" required placeholder="Contoh: Budi Santoso"
                            class="w-full px-3.5 py-2 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1 text-gray-700 dark:text-gray-300">Topik / Subjek *</label>
                        <select id="senderSubject"
                            class="w-full px-3.5 py-2 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="Kolaborasi Proyek Web">Kolaborasi Proyek Web</option>
                            <option value="Tawaran Magang / Kerja">Tawaran Magang / Kerja</option>
                            <option value="Diskusi Tugas & Pemrograman">Diskusi Tugas & Pemrograman</option>
                            <option value="Pertanyaan Umum">Pertanyaan Umum</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold mb-1 text-gray-700 dark:text-gray-300">Isi Pesan *</label>
                        <textarea id="senderMessage" rows="4" required placeholder="Tuliskan pesan atau detail kebutuhan Anda di sini..."
                            class="w-full px-3.5 py-2 text-sm bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <button type="submit"
                        class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-xl transition shadow-sm flex items-center justify-center gap-2">
                        <span>Kirim via Aplikasi Email</span>
                        <span>→</span>
                    </button>
                </form>
            </div>

            <p class="text-[11px] text-gray-400 dark:text-gray-500 mt-4 pt-3 border-t border-gray-100 dark:border-gray-800">
                Pesan akan diteruskan langsung ke alamat <span class="font-medium text-gray-600 dark:text-gray-300">pinkandhea108@email.com</span>.
            </p>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    // 1. Fungsi Salin Email Otomatis
    function copyEmail() {
        const email = 'pinkandhea108@email.com';
        navigator.clipboard.writeText(email).then(() => {
            const btn = document.getElementById('copyEmailBtn');
            const originalText = btn.textContent;
            btn.textContent = 'Tersalin ✓';
            btn.classList.add('bg-emerald-600', 'text-white');

            setTimeout(() => {
                btn.textContent = originalText;
                btn.classList.remove('bg-emerald-600', 'text-white');
            }, 2000);
        });
    }

    // 2. Susun & Buka Draf Email Otomatis dari Form
    document.getElementById('quickContactForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const name = document.getElementById('senderName').value.trim();
        const subject = document.getElementById('senderSubject').value;
        const message = document.getElementById('senderMessage').value.trim();

        const fullSubject = encodeURIComponent(`[Portfolio] ${subject} — dari ${name}`);
        const fullBody = encodeURIComponent(`Halo Pinkan,\n\nPerkenalkan saya ${name}.\n\n${message}\n\nSalam,\n${name}`);

        window.location.href = `mailto:pinkandhea108@email.com?subject=${fullSubject}&body=${fullBody}`;
    });
</script>
@endpush