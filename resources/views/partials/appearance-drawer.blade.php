{{-- TOMBOL PEMICU MELAYANG DI POJOK KANAN BAWAH --}}
<button type="button" id="openAppearanceBtn"
    class="fixed bottom-5 right-5 z-40 flex items-center gap-2 px-4 py-2.5 rounded-full bg-gray-900 text-white dark:bg-white dark:text-gray-900 shadow-lg hover:scale-105 transition-all text-xs font-semibold border border-gray-700/20">
    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
    </svg>
    <span>Tema</span>
</button>

{{-- BACKDROP GELAP SAAT PANEL DIBUKA --}}
<div id="appearanceBackdrop" class="fixed inset-0 z-40 hidden bg-black/40 backdrop-blur-[2px] transition-opacity"></div>

{{-- PANEL SAMPING ALA GOOGLE CHROME & MICROSOFT EDGE --}}
<aside id="appearanceDrawer"
    class="fixed top-0 right-0 z-50 h-full w-80 sm:w-96 bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 border-l border-gray-200 dark:border-gray-800 shadow-2xl transform translate-x-full transition-transform duration-300 flex flex-col">

    {{-- Header Panel --}}
    <div class="px-5 py-4 border-b border-gray-200 dark:border-gray-800 flex items-center justify-between">
        <div>
            <h3 class="text-base font-bold">Appearance</h3>
            <p class="text-xs text-gray-500 dark:text-gray-400">Tema, warna aksen & wallpaper selaras</p>
        </div>
        <button type="button" id="closeAppearanceBtn"
            class="p-1.5 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Isi Pengaturan --}}
    <div class="p-5 space-y-6 overflow-y-auto flex-1">

        {{-- 1. MODE TAMPILAN (LIGHT / DARK / SYSTEM) --}}
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-3">
                Mode Tampilan
            </label>
            <div class="grid grid-cols-3 gap-2.5">
                <button type="button" data-theme-mode="light"
                    class="theme-mode-btn p-2 rounded-xl border-2 border-gray-200 dark:border-gray-700 text-center transition hover:border-blue-500">
                    <div class="h-11 rounded-lg bg-gray-100 border border-gray-300 mb-1.5 p-1.5 flex flex-col justify-between">
                        <div class="w-8 h-1.5 rounded bg-blue-500"></div>
                        <div class="w-full h-3 rounded bg-white shadow-xs"></div>
                    </div>
                    <span class="text-xs font-semibold">Light</span>
                </button>

                <button type="button" data-theme-mode="dark"
                    class="theme-mode-btn p-2 rounded-xl border-2 border-gray-200 dark:border-gray-700 text-center transition hover:border-blue-500">
                    <div class="h-11 rounded-lg bg-gray-950 border border-gray-700 mb-1.5 p-1.5 flex flex-col justify-between">
                        <div class="w-8 h-1.5 rounded bg-blue-400"></div>
                        <div class="w-full h-3 rounded bg-gray-800"></div>
                    </div>
                    <span class="text-xs font-semibold">Dark</span>
                </button>

                <button type="button" data-theme-mode="system"
                    class="theme-mode-btn p-2 rounded-xl border-2 border-gray-200 dark:border-gray-700 text-center transition hover:border-blue-500">
                    <div class="h-11 rounded-lg overflow-hidden border border-gray-400 mb-1.5 grid grid-cols-2">
                        <div class="bg-gray-100 p-1"><div class="w-4 h-1.5 rounded bg-blue-500"></div></div>
                        <div class="bg-gray-900 p-1"><div class="w-4 h-1.5 rounded bg-blue-400"></div></div>
                    </div>
                    <span class="text-xs font-semibold">System</span>
                </button>
            </div>
        </div>

        {{-- 2. WALLPAPER & LATAR BELAKANG --}}
        <div>
            <div class="flex items-center justify-between mb-3">
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                    Wallpaper Latar
                </label>
                <label class="inline-flex items-center gap-1.5 text-[11px] font-medium text-gray-600 dark:text-gray-300 cursor-pointer">
                    <input type="checkbox" id="autoSyncColorToggle" checked class="rounded accent-blue-600">
                    <span>Selaraskan warna</span>
                </label>
            </div>

            <div class="grid grid-cols-3 gap-2.5">
                <button type="button" data-wallpaper="none"
                    class="wallpaper-btn h-16 rounded-xl border-2 border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-950 flex items-center justify-center text-[11px] font-semibold transition hover:border-blue-500">
                    Polos
                </button>

                <button type="button" data-wallpaper="aurora"
                    style="background: linear-gradient(135deg, #e0e7ff 0%, #fce7f3 50%, #dbeafe 100%);"
                    class="wallpaper-btn h-16 rounded-xl border-2 border-gray-200 dark:border-gray-700 flex items-end p-1.5 text-[10px] font-bold text-gray-800 transition hover:border-blue-500">
                    Aurora
                </button>

                <button type="button" data-wallpaper="sunset"
                    style="background: linear-gradient(135deg, #ffedd5 0%, #fecdd3 50%, #f3e8ff 100%);"
                    class="wallpaper-btn h-16 rounded-xl border-2 border-gray-200 dark:border-gray-700 flex items-end p-1.5 text-[10px] font-bold text-gray-800 transition hover:border-blue-500">
                    Sunset
                </button>

                <button type="button" data-wallpaper="midnight"
                    style="background: radial-gradient(circle at top left, #1e1b4b, #0f172a 60%, #311042);"
                    class="wallpaper-btn h-16 rounded-xl border-2 border-gray-200 dark:border-gray-700 flex items-end p-1.5 text-[10px] font-bold text-white transition hover:border-blue-500">
                    Midnight
                </button>

                <button type="button" data-wallpaper="grid"
                    style="background-color: #f8fafc; background-image: linear-gradient(#cbd5e1 1px, transparent 1px), linear-gradient(90deg, #cbd5e1 1px, transparent 1px); background-size: 14px 14px;"
                    class="wallpaper-btn h-16 rounded-xl border-2 border-gray-200 dark:border-gray-700 flex items-end p-1.5 text-[10px] font-bold text-gray-800 transition hover:border-blue-500">
                    Grid
                </button>

                {{-- Upload Gambar Sendiri --}}
                <label
                    class="h-16 rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-700 flex flex-col items-center justify-center text-[10px] font-semibold text-gray-600 dark:text-gray-300 cursor-pointer hover:border-blue-500 transition">
                    <svg class="w-4 h-4 mb-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    <span>Upload</span>
                    <input type="file" id="wallpaperUploadInput" accept="image/*" class="hidden">
                </label>
            </div>
        </div>

        {{-- 3. WARNA TEMA (ACCENT COLOR) --}}
        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-3">
                Warna Tema (Accent)
            </label>
            <div class="flex flex-wrap items-center gap-3">
                <button type="button" data-accent="#2563eb" data-accent-hover="#1d4ed8" title="Ocean Blue"
                    class="accent-btn w-8 h-8 rounded-full bg-[#2563eb] ring-offset-2 dark:ring-offset-gray-900 transition transform hover:scale-110"></button>
                <button type="button" data-accent="#e11d48" data-accent-hover="#be123c" title="Rose Pink"
                    class="accent-btn w-8 h-8 rounded-full bg-[#e11d48] ring-offset-2 dark:ring-offset-gray-900 transition transform hover:scale-110"></button>
                <button type="button" data-accent="#7c3aed" data-accent-hover="#6d28d9" title="Royal Purple"
                    class="accent-btn w-8 h-8 rounded-full bg-[#7c3aed] ring-offset-2 dark:ring-offset-gray-900 transition transform hover:scale-110"></button>
                <button type="button" data-accent="#059669" data-accent-hover="#047857" title="Emerald Green"
                    class="accent-btn w-8 h-8 rounded-full bg-[#059669] ring-offset-2 dark:ring-offset-gray-900 transition transform hover:scale-110"></button>
                <button type="button" data-accent="#d97706" data-accent-hover="#b45309" title="Sunset Amber"
                    class="accent-btn w-8 h-8 rounded-full bg-[#d97706] ring-offset-2 dark:ring-offset-gray-900 transition transform hover:scale-110"></button>
                <button type="button" data-accent="#0891b2" data-accent-hover="#0e7490" title="Teal Cyan"
                    class="accent-btn w-8 h-8 rounded-full bg-[#0891b2] ring-offset-2 dark:ring-offset-gray-900 transition transform hover:scale-110"></button>

                {{-- Custom Color Picker ala Google Chrome --}}
                <label title="Pilih Warna Bebas"
                    class="w-8 h-8 rounded-full border-2 border-dashed border-gray-400 flex items-center justify-center cursor-pointer hover:scale-110 transition overflow-hidden relative">
                    <span class="text-xs font-bold text-gray-600 dark:text-gray-300">+</span>
                    <input type="color" id="customColorPicker" value="#2563eb"
                        class="opacity-0 absolute inset-0 w-full h-full cursor-pointer">
                </label>
            </div>
        </div>
    </div>

    {{-- Footer Panel --}}
    <div class="p-4 border-t border-gray-200 dark:border-gray-800">
        <button type="button" id="resetAppearanceBtn"
            class="w-full py-2 px-4 rounded-xl text-xs font-semibold bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 transition">
            Reset ke Pengaturan Default
        </button>
    </div>
</aside>

{{-- ENGINE WARNA DINAMIS & GLASSMORPHISM SELURUH TAB --}}
<style id="dynamicAppearanceStyle">
    :root {
        --accent-color: #2563eb;
        --accent-hover: #1d4ed8;
    }

    /* Jaga shadow kartu tetap terlihat jelas di mode Light maupun Dark (polos & wallpaper) */
    html:not(.dark) .bg-white {
        box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.07), 0 1px 3px 0 rgba(15, 23, 42, 0.04) !important;
    }
    html.dark .dark\:bg-gray-900 {
        box-shadow: 0 6px 20px -2px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.04) !important;
    }

    html:not(.dark) body { color: #111827; }
    html.dark body { color: #f3f4f6; }

    /* Terapkan warna tema ke seluruh komponen di semua tab (Home, About, Skills, Projects, Contact, Navbar) */
    .bg-blue-600,
    .bg-blue-500 {
        background-color: var(--accent-color) !important;
        color: #ffffff !important;
    }
    .hover\:bg-blue-700:hover,
    .hover\:bg-blue-600:hover {
        background-color: var(--accent-hover) !important;
        color: #ffffff !important;
    }
    .text-blue-600,
    .text-blue-500,
    .text-blue-700,
    .dark .dark\:text-blue-400,
    .dark .dark\:text-blue-300,
    .group:hover .group-hover\:text-blue-600,
    .dark .group:hover .dark\:group-hover\:text-blue-400 {
        color: var(--accent-color) !important;
    }
    .bg-blue-50,
    .bg-blue-100,
    .dark .dark\:bg-blue-900\/40 {
        background-color: color-mix(in srgb, var(--accent-color) 14%, transparent) !important;
    }
    .border-blue-500,
    .border-blue-600,
    .hover\:border-blue-500:hover {
        border-color: var(--accent-color) !important;
    }
    .focus\:ring-blue-500:focus {
        --tw-ring-color: var(--accent-color) !important;
    }

    /* Efek Kaca + Tint Warna Selaras ala Material You Chrome & Edge */
    html.has-wallpaper body {
        background-attachment: fixed !important;
        background-size: cover !important;
        background-position: center !important;
    }
    html.has-wallpaper nav,
    html.has-wallpaper footer,
    html.has-wallpaper .bg-white {
        background-color: color-mix(in srgb, var(--accent-color) 5%, rgba(255, 255, 255, 0.86)) !important;
        backdrop-filter: blur(12px);
        box-shadow: 0 8px 24px -4px rgba(0, 0, 0, 0.06);
        border-color: color-mix(in srgb, var(--accent-color) 18%, rgba(229, 231, 235, 0.8)) !important;
    }
    html.dark.has-wallpaper nav,
    html.dark.has-wallpaper footer,
    html.dark.has-wallpaper .dark\:bg-gray-900 {
        background-color: color-mix(in srgb, var(--accent-color) 10%, rgba(17, 24, 39, 0.85)) !important;
        backdrop-filter: blur(12px);
        box-shadow: 0 8px 24px -4px rgba(0, 0, 0, 0.28);
        border-color: color-mix(in srgb, var(--accent-color) 25%, rgba(31, 41, 55, 0.85)) !important;
    }

    @media (max-width: 640px) {
        footer { padding-bottom: 4.5rem !important; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const drawer = document.getElementById('appearanceDrawer');
    const backdrop = document.getElementById('appearanceBackdrop');
    const openBtn = document.getElementById('openAppearanceBtn');
    const closeBtn = document.getElementById('closeAppearanceBtn');
    const resetBtn = document.getElementById('resetAppearanceBtn');
    const autoSyncToggle = document.getElementById('autoSyncColorToggle');

    // Sembunyikan tombol Dark/Light Mode lama di pojok kanan bawah jika masih tersisa
    document.querySelectorAll('button').forEach(btn => {
        const label = btn.textContent.trim();
        if (btn.id !== 'openAppearanceBtn' && (label.includes('Dark Mode') || label.includes('Light Mode'))) {
        btn.remove();
        }
    });

    function toggleDrawer(open) {
        drawer.classList.toggle('translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
    }
    openBtn.addEventListener('click', () => toggleDrawer(true));
    closeBtn.addEventListener('click', () => toggleDrawer(false));
    backdrop.addEventListener('click', () => toggleDrawer(false));

    // Simpan status toggle sinkronisasi warna
    const savedSync = localStorage.getItem('pref_auto_sync_color');
    autoSyncToggle.checked = savedSync === null ? true : savedSync === 'true';
    autoSyncToggle.addEventListener('change', function () {
        localStorage.setItem('pref_auto_sync_color', this.checked);
    });

    // 1. MODE TAMPILAN (LIGHT / DARK / SYSTEM)
    function applyThemeMode(mode) {
        localStorage.setItem('pref_theme_mode', mode);
        localStorage.setItem('theme', mode);

        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const isDark = mode === 'dark' || (mode === 'system' && prefersDark);

        document.documentElement.classList.toggle('dark', isDark);
        document.body.classList.toggle('dark', isDark);

        document.querySelectorAll('.theme-mode-btn').forEach(btn => {
            const active = btn.dataset.themeMode === mode;
            btn.classList.toggle('border-blue-500', active);
            btn.classList.toggle('bg-blue-50/50', active);
            btn.classList.toggle('dark:bg-gray-800', active);
        });
    }

    document.querySelectorAll('.theme-mode-btn').forEach(btn => {
        btn.addEventListener('click', () => applyThemeMode(btn.dataset.themeMode));
    });

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
        if (localStorage.getItem('pref_theme_mode') === 'system') {
            applyThemeMode('system');
        }
    });

    // 2. WARNA TEMA
    function applyAccentColor(color, hoverColor) {
        const hover = hoverColor || color;
        localStorage.setItem('pref_accent_color', color);
        localStorage.setItem('pref_accent_hover', hover);

        document.documentElement.style.setProperty('--accent-color', color);
        document.documentElement.style.setProperty('--accent-hover', hover);
        document.getElementById('customColorPicker').value = color;

        document.querySelectorAll('.accent-btn').forEach(btn => {
            const active = btn.dataset.accent.toLowerCase() === color.toLowerCase();
            btn.classList.toggle('ring-2', active);
            btn.classList.toggle('ring-gray-900', active);
            btn.classList.toggle('dark:ring-white', active);
        });
    }

    document.querySelectorAll('.accent-btn').forEach(btn => {
        btn.addEventListener('click', () => applyAccentColor(btn.dataset.accent, btn.dataset.accentHover));
    });

    document.getElementById('customColorPicker').addEventListener('input', function (e) {
        applyAccentColor(e.target.value, e.target.value);
    });

    // 3. WALLPAPER + PENYELARASAN WARNA OTOMATIS ALA CHROME & EDGE
    const presetWallpapers = {
        none: {
            bg: '',
            accent: '#2563eb',
            hover: '#1d4ed8',
            theme: 'light'
        },
        aurora: {
            bg: 'linear-gradient(135deg, #e0e7ff 0%, #fce7f3 50%, #dbeafe 100%)',
            accent: '#7c3aed',
            hover: '#6d28d9',
            theme: 'light'
        },
        sunset: {
            bg: 'linear-gradient(135deg, #ffedd5 0%, #fecdd3 50%, #f3e8ff 100%)',
            accent: '#e11d48',
            hover: '#be123c',
            theme: 'light'
        },
        midnight: {
            bg: 'radial-gradient(circle at top left, #1e1b4b, #0f172a 60%, #311042)',
            accent: '#8b5cf6',
            hover: '#7c3aed',
            theme: 'dark'
        },
        grid: {
            bg: 'linear-gradient(rgba(148, 163, 184, 0.22) 1px, transparent 1px), linear-gradient(90deg, rgba(148, 163, 184, 0.22) 1px, transparent 1px)',
            accent: '#0891b2',
            hover: '#0e7490',
            theme: 'light'
        }
    };

    function applyWallpaper(type, customDataUrl = null, isUserAction = false) {
        localStorage.setItem('pref_wallpaper_type', type);
        if (customDataUrl) {
            localStorage.setItem('pref_wallpaper_custom', customDataUrl);
        }

        const body = document.body;
        body.style.backgroundImage = '';
        body.style.backgroundSize = '';

        if (type === 'none') {
            document.documentElement.classList.remove('has-wallpaper');
            if (isUserAction) {
                applyThemeMode('light');
                if (autoSyncToggle.checked) {
                    applyAccentColor(presetWallpapers.none.accent, presetWallpapers.none.hover);
                }
            }
        } else if (type === 'custom' && (customDataUrl || localStorage.getItem('pref_wallpaper_custom'))) {
            const img = customDataUrl || localStorage.getItem('pref_wallpaper_custom');
            document.documentElement.classList.add('has-wallpaper');
            body.style.backgroundImage = `url("${img}")`;
        } else if (presetWallpapers[type]) {
            const preset = presetWallpapers[type];
            document.documentElement.classList.add('has-wallpaper');
            body.style.backgroundImage = preset.bg;
            if (type === 'grid') {
                body.style.backgroundSize = '24px 24px';
            }
            if (isUserAction) {
                applyThemeMode(preset.theme);
                if (autoSyncToggle.checked) {
                    applyAccentColor(preset.accent, preset.hover);
                }
            }
        }

        document.querySelectorAll('.wallpaper-btn').forEach(btn => {
            btn.classList.toggle('border-blue-500', btn.dataset.wallpaper === type);
        });
    }

    document.querySelectorAll('.wallpaper-btn').forEach(btn => {
        btn.addEventListener('click', () => applyWallpaper(btn.dataset.wallpaper, null, true));
    });

    // Ekstrak warna dominan dari foto wallpaper yang diunggah (Material You)
    function extractDominantColor(ctx, width, height) {
        const data = ctx.getImageData(0, 0, width, height).data;
        let r = 0, g = 0, b = 0, count = 0;

        for (let i = 0; i < data.length; i += 40) {
            const red = data[i], green = data[i + 1], blue = data[i + 2];
            const max = Math.max(red, green, blue);
            const min = Math.min(red, green, blue);
            // Ambil piksel yang cukup berwarna (hindari putih polos atau hitam pekat)
            if (max - min > 25 && max > 50 && min < 225) {
                r += red;
                g += green;
                b += blue;
                count++;
            }
        }

        if (count === 0) return '#2563eb';
        r = Math.round(r / count);
        g = Math.round(g / count);
        b = Math.round(b / count);

        return '#' + [r, g, b].map(x => x.toString(16).padStart(2, '0')).join('');
    }

    document.getElementById('wallpaperUploadInput').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (event) {
            const img = new Image();
            img.onload = function () {
                const canvas = document.createElement('canvas');
                const maxWidth = 1600;
                const scale = Math.min(1, maxWidth / img.width);
                canvas.width = img.width * scale;
                canvas.height = img.height * scale;

                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

                const compressedUrl = canvas.toDataURL('image/jpeg', 0.8);
                applyWallpaper('custom', compressedUrl, true);

                if (autoSyncToggle.checked) {
                    const dominantHex = extractDominantColor(ctx, canvas.width, canvas.height);
                    applyAccentColor(dominantHex, dominantHex);
                }
            };
            img.src = event.target.result;
        };
        reader.readAsDataURL(file);
    });

    // Reset Default
    resetBtn.addEventListener('click', function () {
        ['pref_theme_mode', 'theme', 'pref_accent_color', 'pref_accent_hover', 'pref_wallpaper_type', 'pref_wallpaper_custom', 'pref_auto_sync_color']
            .forEach(key => localStorage.removeItem(key));

        autoSyncToggle.checked = true;
        applyThemeMode('light');
        applyAccentColor('#2563eb', '#1d4ed8');
        applyWallpaper('none', null, false);
    });

    // Terapkan pengaturan tersimpan saat halaman dimuat
    applyThemeMode(localStorage.getItem('pref_theme_mode') || 'light');
    applyAccentColor(
        localStorage.getItem('pref_accent_color') || '#2563eb',
        localStorage.getItem('pref_accent_hover') || '#1d4ed8'
    );
    applyWallpaper(localStorage.getItem('pref_wallpaper_type') || 'none', null, false);
});
</script>