<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\project;
use App\Models\skill;

class PageController extends Controller
{
    // --- HALAMAN UTAMA ---
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function projects()
    {
        $projects = project::latest()->get();
        return view('projects', compact('projects'));
    }

    public function skills()
    {
        $skills = skill::all();
        return view('skills', compact('skills'));
    }

    public function contact()
    {
        return view('contact');
    }

    // --- UPLOAD & HAPUS PROJECT + LAPORAN PDF ---
    public function storeProject(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required|string|max:100',
            'description' => 'nullable|string',
            'tech_stack'  => 'nullable|string|max:255',
            'github_link' => 'nullable|url|max:255',
            'image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'report_file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,csv,zip,rar,sql,json|max:25600',
        ], [
            'image.required'    => 'Screenshot atau thumbnail project wajib diunggah.',
            'image.image'       => 'File thumbnail harus berupa gambar.',
            'image.mimes'       => 'Format gambar hanya boleh JPG, PNG, atau WEBP.',
            'image.max'         => 'Ukuran gambar terlalu besar (maksimal 5 MB).',
            'report_file.mimes' => 'Format file tidak didukung. Gunakan PDF, Word, PPT, Excel, ZIP, atau SQL.',
            'report_file.max'   => 'Ukuran dokumen terlalu besar (maksimal 25 MB).',
        ]);

        $imagePath = $request->file('image')->store('projects/images', 'public');

        $reportPath = null;
        if ($request->hasFile('report_file')) {
            $reportPath = $request->file('report_file')->store('projects/reports', 'public');
        }

        project::create([
            'title'       => $request->title,
            'category'    => $request->category,
            'description' => $request->description ?? 'Tidak ada deskripsi tambahan.',
            'tech_stack'  => $request->tech_stack,
            'github_link' => $request->github_link,
            'image'       => $imagePath,
            'report_file' => $reportPath,
        ]);

        return redirect()->back()->with('success', 'Project dan dokumentasi berhasil disimpan!');
    }

    public function destroyProject($id)
    {
        $item = project::findOrFail($id);

        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }

        if ($item->report_file && Storage::disk('public')->exists($item->report_file)) {
            Storage::disk('public')->delete($item->report_file);
        }

        $item->delete();
        return redirect()->back()->with('success', 'Project beserta file lampiran berhasil dihapus!');
    }

    // --- LOGIN, REGISTER & LOGOUT ---
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/projects');
        }

        return back()->withErrors(['email' => 'Email atau password salah!']);
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        Auth::login($user);
        return redirect('/projects');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}