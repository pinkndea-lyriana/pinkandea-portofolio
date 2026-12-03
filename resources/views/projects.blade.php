@extends('layouts.app')

@section('title', 'Projects & Arsip Tugas')

@section('content')
<div class="space-y-8">

    {{-- HEADER & LIVE SEARCH --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Projects & Arsip Tugas</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Dokumentasi proyek pengembangan web, studi kasus, dan laporan kuliah.</p>
        </div>
        <div class="w-full md:w-72">
            <input type="text" id="searchInput" placeholder="Cari judul atau teknologi..."
                class="w-full px-4 py-2 text-sm bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
    </div>

    {{-- FILTER TABS KATEGORI (JAVASCRIPT) --}}
    <div class="flex flex-wrap gap-2" id="categoryFilters">
        <button type="button" data-category="all"
            class="filter-btn active px-4 py-1.5 text-xs font-semibold rounded-full bg-blue-600 text-white transition">
            Semua
        </button>
        <button type="button" data-category="Project Web"
            class="filter-btn px-4 py-1.5 text-xs font-semibold rounded-full bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-blue-600 hover:text-white transition">
            Project Web
        </button>
        <button type="button" data-category="Tugas Kuliah"
            class="filter-btn px-4 py-1.5 text-xs font-semibold rounded-full bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-blue-600 hover:text-white transition">
            Tugas Kuliah
        </button>
        <button type="button" data-category="UI/UX & Lainnya"
            class="filter-btn px-4 py-1.5 text-xs font-semibold rounded-full bg-gray-200 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-blue-600 hover:text-white transition">
            UI/UX & Lainnya
        </button>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- FORM UPLOAD KHUSUS ADMIN --}}
    @if(auth()->check() && auth()->user()->role === 'admin')
        <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-6 rounded-2xl shadow-sm">
            <h3 class="text-lg font-bold mb-4 text-blue-600 dark:text-blue-400">Tambah Project / Laporan Baru</h3>
            <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Judul Project / Tugas *</label>
                    <input type="text" name="title" placeholder="Contoh: Sistem Role Pengguna Laravel" required
                        class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Kategori *</label>
                    <select name="category" required
                        class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="Project Web">Project Web</option>
                        <option value="Tugas Kuliah">Tugas Kuliah</option>
                        <option value="UI/UX & Lainnya">UI/UX & Lainnya</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Teknologi yang Dipakai</label>
                    <input type="text" name="tech_stack" placeholder="Contoh: Laravel 10, Tailwind CSS, MySQL"
                        class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Link GitHub / Live Demo (Opsional)</label>
                    <input type="url" name="github_link" placeholder="https://github.com/username/repo"
                        class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium mb-1">Deskripsi Singkat</label>
                    <textarea name="description" rows="2" placeholder="Jelaskan tujuan, fitur utama, atau hasil dari project ini..."
                        class="w-full px-3.5 py-2 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Screenshot / Thumbnail (JPG/PNG, Maks 2MB) *</label>
                    <input type="file" name="image" id="imageInput" accept="image/*" required
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-900/40 dark:file:text-blue-300">
                    <div id="previewContainer" class="hidden mt-3">
                        <img id="imagePreview" class="h-32 rounded-xl object-cover border border-gray-300 dark:border-gray-700">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">File Dokumen / Presentasi (PDF, Word, PPT, Excel, ZIP - Maks 20MB)</label>
                    <input type="file" name="report_file"
                        accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.csv,.zip,.rar"
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 dark:file:bg-emerald-900/40 dark:file:text-emerald-300">
                </div>

                <div class="md:col-span-2">
                    <button type="submit"
                        class="px-6 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 transition shadow">
                        Simpan ke Portofolio
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- GRID KARTU PROJECT --}}
    <div id="projectGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($projects as $item)
            <div data-category="{{ $item->category ?? 'Project Web' }}"
                class="project-card group bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="relative overflow-hidden bg-gray-100 dark:bg-gray-800 h-48">
                        <span class="absolute top-3 left-3 z-10 px-2.5 py-1 text-[11px] font-semibold rounded-full bg-black/70 text-white backdrop-blur-sm">
                            {{ $item->category ?? 'Project Web' }}
                        </span>
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">Tanpa Gambar</div>
                        @endif
                    </div>

                    <div class="p-5">
                        <h4 class="project-title text-lg font-bold text-gray-900 dark:text-white line-clamp-1">{{ $item->title }}</h4>
                        @if($item->tech_stack)
                            <p class="project-tech text-xs font-medium text-blue-600 dark:text-blue-400 mt-1">{{ $item->tech_stack }}</p>
                        @endif
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 line-clamp-2">
                            {{ $item->description ?? 'Dokumentasi hasil pengembangan sistem & implementasi fitur aplikasi.' }}
                        </p>
                    </div>
                </div>

                <div class="px-5 pb-5 pt-2 border-t border-gray-100 dark:border-gray-800 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <button type="button"
                            onclick='openModal(@json($item->title), @json($item->category ?? "Project Web"), @json($item->tech_stack ?? "-"), @json($item->description ?? "Tidak ada deskripsi tambahan."), @json($item->image ? asset("storage/" . $item->image) : ""), @json($item->report_file ? asset("storage/" . $item->report_file) : ""), @json($item->github_link ?? ""))'
                            class="px-3 py-1.5 text-xs font-semibold bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            Detail
                        </button>

                        @if($item->report_file)
                          @php
                              $ext = strtoupper(pathinfo($item->report_file, PATHINFO_EXTENSION));
                          @endphp
                          <a href="{{ asset('storage/' . $item->report_file) }}" target="_blank"
                              class="px-3 py-1.5 text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300 rounded-lg hover:bg-emerald-600 hover:text-white transition">
                              {{ $ext ?: 'File' }}
                          </a>
                      @endif
                    </div>

                    @if(auth()->check() && auth()->user()->role === 'admin')
                    <div>
                        <label class="block text-sm font-medium mb-1">Screenshot / Thumbnail (JPG/PNG/WEBP, Maks 5MB) *</label>
                        <input type="file" name="image" id="imageInput" accept="image/*" required
                             class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-900/40 dark:file:text-blue-300">
                    <div id="previewContainer" class="hidden mt-3">
                     <img id="imagePreview" class="h-32 rounded-xl object-cover border border-gray-300 dark:border-gray-700">
                    </div>
                </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">File Dokumen / Presentasi (PDF, Word, PPT, Excel, ZIP - Maks 25MB)</label>
                            <input type="file" name="report_file" id="reportFileInput"
                                accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.csv,.zip,.rar,.sql,.json"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 dark:file:bg-emerald-900/40 dark:file:text-emerald-300">
                        </div>
                        <form action="{{ route('projects.destroy', $item->id) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus project beserta file lampirannya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-2.5 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition">
                                Hapus
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-gray-500 col-span-full text-center py-10">Belum ada project yang ditambahkan.</p>
        @endforelse
    </div>
</div>

{{-- MODAL POP-UP DETAIL PROJECT --}}
<div id="detailModal" class="fixed inset-0 z-50 hidden bg-black/70 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 max-w-xl w-full rounded-2xl overflow-hidden shadow-2xl">
        <img id="modalImage" src="" alt="Preview" class="w-full max-h-72 object-cover bg-gray-100 dark:bg-gray-800">
        <div class="p-6 space-y-3">
            <div class="flex items-center justify-between gap-2">
                <span id="modalCategory" class="px-2.5 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300"></span>
                <span id="modalTech" class="text-xs font-medium text-gray-500 dark:text-gray-400"></span>
            </div>
            <h3 id="modalTitle" class="text-xl font-bold text-gray-900 dark:text-white"></h3>
            <p id="modalDesc" class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed"></p>

            <div class="pt-4 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 dark:border-gray-800">
                <div class="flex gap-2">
                    <a id="modalPdfBtn" href="#" target="_blank"
                      class="hidden px-4 py-2 text-xs font-semibold bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition">
                      Buka / Unduh Lampiran
                  </a>
                    <a id="modalGithubBtn" href="#" target="_blank"
                        class="hidden px-4 py-2 text-xs font-semibold bg-gray-800 text-white dark:bg-gray-700 rounded-xl hover:bg-gray-900 transition">
                        Lihat Repository
                    </a>
                </div>
                <button type="button" onclick="closeModal()"
                    class="px-4 py-2 text-xs font-semibold bg-gray-200 dark:bg-gray-800 text-gray-800 dark:text-gray-200 rounded-xl hover:bg-gray-300">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // 1. Validasi Ukuran File Instan & Live Image Preview
 const imageInput = document.getElementById('imageInput');
 if (imageInput) {
     imageInput.addEventListener('change', function(e) {
         const file = e.target.files[0];
         if (!file) return;

         if (file.size > 5 * 1024 * 1024) {
             alert('Ukuran gambar melebihi 5 MB! Silakan pilih atau kompres gambar terlebih dahulu.');
             this.value = '';
             document.getElementById('previewContainer').classList.add('hidden');
             return;
         }

         const reader = new FileReader();
         reader.onload = function(event) {
             document.getElementById('imagePreview').src = event.target.result;
             document.getElementById('previewContainer').classList.remove('hidden');
         };
         reader.readAsDataURL(file);
     });
 }

 const reportFileInput = document.getElementById('reportFileInput');
 if (reportFileInput) {
     reportFileInput.addEventListener('change', function(e) {
         const file = e.target.files[0];
         if (!file) return;

         if (file.size > 25 * 1024 * 1024) {
             alert('Ukuran dokumen melebihi 25 MB! Silakan perkecil ukuran file atau simpan source code besar di GitHub.');
             this.value = '';
         }
     });
 }

    // 2. Kombinasi Live Search + Filter Kategori
    let activeCategory = 'all';
    const searchInput = document.getElementById('searchInput');
    const filterButtons = document.querySelectorAll('.filter-btn');

    function filterProjects() {
        const keyword = searchInput.value.toLowerCase();
        const cards = document.querySelectorAll('.project-card');

        cards.forEach(card => {
            const title = card.querySelector('.project-title').textContent.toLowerCase();
            const techEl = card.querySelector('.project-tech');
            const tech = techEl ? techEl.textContent.toLowerCase() : '';
            const category = card.getAttribute('data-category');

            const matchSearch = title.includes(keyword) || tech.includes(keyword);
            const matchCategory = activeCategory === 'all' || category === activeCategory;

            card.style.display = (matchSearch && matchCategory) ? 'flex' : 'none';
        });
    }

    searchInput.addEventListener('keyup', filterProjects);

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            filterButtons.forEach(b => {
                b.classList.remove('bg-blue-600', 'text-white');
                b.classList.add('bg-gray-200', 'dark:bg-gray-800', 'text-gray-700', 'dark:text-gray-300');
            });
            this.classList.remove('bg-gray-200', 'dark:bg-gray-800', 'text-gray-700', 'dark:text-gray-300');
            this.classList.add('bg-blue-600', 'text-white');

            activeCategory = this.getAttribute('data-category');
            filterProjects();
        });
    });

    // 3. Modal Detail Lengkap
    function openModal(title, category, tech, desc, imageUrl, pdfUrl, githubUrl) {
        document.getElementById('modalTitle').textContent = title;
        document.getElementById('modalCategory').textContent = category;
        document.getElementById('modalTech').textContent = tech;
        document.getElementById('modalDesc').textContent = desc;

        const modalImg = document.getElementById('modalImage');
        if (imageUrl) {
            modalImg.src = imageUrl;
            modalImg.classList.remove('hidden');
        } else {
            modalImg.classList.add('hidden');
        }

        const pdfBtn = document.getElementById('modalPdfBtn');
        if (pdfUrl) {
            pdfBtn.href = pdfUrl;
            pdfBtn.classList.remove('hidden');
        } else {
            pdfBtn.classList.add('hidden');
        }

        const githubBtn = document.getElementById('modalGithubBtn');
        if (githubUrl) {
            githubBtn.href = githubUrl;
            githubBtn.classList.remove('hidden');
        } else {
            githubBtn.classList.add('hidden');
        }

        document.getElementById('detailModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('detailModal').classList.add('hidden');
    }
</script>
@endpush