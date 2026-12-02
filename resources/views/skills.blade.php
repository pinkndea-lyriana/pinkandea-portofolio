@extends('layouts.app')

@section('title', 'Skills')

@section('content')
<div class="space-y-8">
    <div>
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Keahlian & Tech Stack</h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Teknologi dan perangkat yang digunakan dalam pengembangan proyek.</p>
    </div>

    {{-- DAFTAR SKILL DARI DATABASE --}}
    @if(isset($skills) && $skills->count() > 0)
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            @foreach($skills as $skill)
                <div class="p-4 rounded-xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 shadow-sm hover:border-blue-500 transition">
                    <div class="font-bold text-gray-900 dark:text-white">
                        {{ $skill->name ?? $skill->skill ?? $skill->title ?? 'Skill' }}
                    </div>
                    @if(!empty($skill->level))
                        <span class="inline-block mt-1.5 px-2.5 py-0.5 text-xs rounded-full bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                            {{ $skill->level }}
                        </span>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    {{-- KATEGORI TECH STACK UTAMA --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
        <div class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 space-y-3">
            <h3 class="font-bold text-lg text-blue-600 dark:text-blue-400">Backend & Server</h3>
            <div class="flex flex-wrap gap-2">
                <span class="px-3 py-1 text-xs font-medium rounded-lg bg-gray-100 dark:bg-gray-800">PHP 8</span>
                <span class="px-3 py-1 text-xs font-medium rounded-lg bg-gray-100 dark:bg-gray-800">Laravel 10</span>
                <span class="px-3 py-1 text-xs font-medium rounded-lg bg-gray-100 dark:bg-gray-800">REST API</span>
                <span class="px-3 py-1 text-xs font-medium rounded-lg bg-gray-100 dark:bg-gray-800">Middleware Auth</span>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 space-y-3">
            <h3 class="font-bold text-lg text-blue-600 dark:text-blue-400">Frontend & Interaktif</h3>
            <div class="flex flex-wrap gap-2">
                <span class="px-3 py-1 text-xs font-medium rounded-lg bg-gray-100 dark:bg-gray-800">HTML5 & CSS3</span>
                <span class="px-3 py-1 text-xs font-medium rounded-lg bg-gray-100 dark:bg-gray-800">Tailwind CSS</span>
                <span class="px-3 py-1 text-xs font-medium rounded-lg bg-gray-100 dark:bg-gray-800">JavaScript (DOM)</span>
                <span class="px-3 py-1 text-xs font-medium rounded-lg bg-gray-100 dark:bg-gray-800">Blade Template</span>
            </div>
        </div>

        <div class="p-6 rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 space-y-3">
            <h3 class="font-bold text-lg text-blue-600 dark:text-blue-400">Database & Tools</h3>
            <div class="flex flex-wrap gap-2">
                <span class="px-3 py-1 text-xs font-medium rounded-lg bg-gray-100 dark:bg-gray-800">MySQL</span>
                <span class="px-3 py-1 text-xs font-medium rounded-lg bg-gray-100 dark:bg-gray-800">Git & GitHub</span>
                <span class="px-3 py-1 text-xs font-medium rounded-lg bg-gray-100 dark:bg-gray-800">Laragon</span>
                <span class="px-3 py-1 text-xs font-medium rounded-lg bg-gray-100 dark:bg-gray-800">VS Code</span>
            </div>
        </div>
    </div>
</div>
@endsection