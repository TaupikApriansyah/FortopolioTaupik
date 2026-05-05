<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssignmentController extends Controller
{
    private const ALLOWED_EXTENSIONS = [
        'pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx',
        'zip', 'rar', 'png', 'jpg', 'jpeg', 'html', 'css', 'js',
    ];

    public function index(): View
    {
        $assignments = Assignment::query()
            ->withCount('submissions')
            ->latest()
            ->get();

        $submissions = Submission::query()
            ->with('assignment')
            ->latest()
            ->get();

        return view('admin.dashboard', compact('assignments', 'submissions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'deadline' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:1500'],
            'assignment_files' => ['required', 'array', 'min:1'],
            'assignment_files.*' => ['required', 'file', 'max:20480'],
        ]);

        foreach ($request->file('assignment_files', []) as $file) {
            $this->validateExtension($file->getClientOriginalExtension());

            $path = $file->store('assignments', 'local');

            Assignment::create([
                'title' => $validated['title'],
                'deadline' => $validated['deadline'] ?? null,
                'note' => $validated['note'] ?? null,
                'file_path' => $path,
                'file_original_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'file_mime' => $file->getMimeType(),
            ]);
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Tugas berhasil dipublikasikan.');
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        Storage::disk('local')->delete($assignment->file_path);

        foreach ($assignment->submissions as $submission) {
            Storage::disk('local')->delete($submission->file_path);
            $submission->delete();
        }

        $assignment->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Tugas dan data pengumpulannya berhasil dihapus.');
    }

    public function downloadAssignment(Assignment $assignment): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($assignment->file_path), 404);

        return Storage::disk('local')->download(
            $assignment->file_path,
            $assignment->file_original_name
        );
    }

    public function downloadSubmission(Submission $submission): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($submission->file_path), 404);

        return Storage::disk('local')->download(
            $submission->file_path,
            $submission->file_original_name
        );
    }

    private function validateExtension(string $extension): void
    {
        abort_unless(
            in_array(strtolower($extension), self::ALLOWED_EXTENSIONS, true),
            422,
            'Format file tidak didukung.'
        );
    }
}
