<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PageController extends Controller
{
    private const ALLOWED_EXTENSIONS = [
        'pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx',
        'zip', 'rar', 'png', 'jpg', 'jpeg', 'html', 'css', 'js',
    ];

    public function home(): View
    {
        $assignments = Assignment::query()
            ->latest()
            ->get();

        $submissionCount = Submission::query()->count();

        return view('pages.home', compact('assignments', 'submissionCount'));
    }

    public function downloadAssignment(Assignment $assignment): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($assignment->file_path), 404);

        return Storage::disk('local')->download(
            $assignment->file_path,
            $assignment->file_original_name
        );
    }

    public function storeSubmission(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:150'],
            'student_id' => ['nullable', 'string', 'max:100'],
            'assignment_id' => ['required', 'exists:assignments,id'],
            'submission_file' => ['required', 'file', 'max:20480'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $file = $request->file('submission_file');
        $this->validateExtension($file->getClientOriginalExtension());

        $path = $file->store('submissions', 'local');

        Submission::create([
            'assignment_id' => $validated['assignment_id'],
            'student_name' => $validated['student_name'],
            'student_id' => $validated['student_id'] ?? null,
            'note' => $validated['note'] ?? null,
            'file_path' => $path,
            'file_original_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'file_mime' => $file->getMimeType(),
        ]);

        return redirect()
            ->route('home')
            ->with('success', 'Jawaban berhasil dikumpulkan.');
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
