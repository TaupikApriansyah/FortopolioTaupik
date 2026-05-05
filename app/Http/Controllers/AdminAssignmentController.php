<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AdminAssignmentController extends Controller
{
    private function ensureAdmin()
    {
        if (! session('admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Silakan login sebagai admin terlebih dahulu.');
        }

        return null;
    }

    public function loginForm(): View|RedirectResponse
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string'],
        ]);

        $password = config('portfolio.admin_password', 'admin123');

        if (! hash_equals($password, $validated['password'])) {
            return back()->withInput()->with('error', 'Password admin salah.');
        }

        $request->session()->regenerate();
        $request->session()->put('admin_logged_in', true);

        return redirect()->route('admin.dashboard')->with('success', 'Berhasil masuk ke admin panel.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('admin_logged_in');
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Admin berhasil logout.');
    }

    public function dashboard(): View|RedirectResponse
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        try {
            $assignments = Assignment::latest()->get();
            $databaseReady = true;
        } catch (\Throwable $exception) {
            Log::warning('Assignment data cannot be loaded in admin dashboard.', ['message' => $exception->getMessage()]);
            $assignments = new Collection();
            $databaseReady = false;
        }

        return view('admin.dashboard', compact('assignments', 'databaseReady'));
    }

    public function store(Request $request): RedirectResponse
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'file' => ['required', 'file', 'max:10240'],
        ]);

        $uploadDir = public_path('uploads/assignments');

        if (! File::exists($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        $file = $request->file('file');
        $safeName = time().'_'.preg_replace('/[^A-Za-z0-9_.-]/', '_', $file->getClientOriginalName());
        $file->move($uploadDir, $safeName);

        try {
            Assignment::create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'file_path' => 'uploads/assignments/'.$safeName,
                'original_name' => $file->getClientOriginalName(),
                'file_size' => File::size(public_path('uploads/assignments/'.$safeName)),
            ]);
        } catch (\Throwable $exception) {
            File::delete(public_path('uploads/assignments/'.$safeName));
            Log::error('Assignment upload failed.', ['message' => $exception->getMessage()]);

            return redirect()->route('admin.dashboard')->with('error', 'Database belum siap. Buat database, atur .env, lalu jalankan php artisan migrate.');
        }

        return redirect()->route('admin.dashboard')->with('success', 'Tugas berhasil diupload.');
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        if ($redirect = $this->ensureAdmin()) {
            return $redirect;
        }

        $filePath = public_path($assignment->file_path);

        if (File::exists($filePath)) {
            File::delete($filePath);
        }

        $assignment->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Tugas berhasil dihapus.');
    }

    public function download(Assignment $assignment)
    {
        $filePath = public_path($assignment->file_path);

        abort_unless(File::exists($filePath), 404, 'File tidak ditemukan.');

        return response()->download($filePath, $assignment->original_name);
    }
}
