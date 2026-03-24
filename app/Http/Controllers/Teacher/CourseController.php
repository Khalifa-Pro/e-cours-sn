<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Teacher\CourseRequest;
use App\Models\Course;
use App\Models\Niveau;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function create(): View
    {
        return view('teacher.course-form', [
            'subjects' => Subject::all(),
            'niveaux'  => Niveau::ordered()->get(),
        ]);
    }

    public function store(CourseRequest $request): RedirectResponse
    {
        $data = $this->prepareData($request);
        $data['teacher_id'] = Auth::id();
        $data['status']     = $request->input('action') === 'publish'
            ? Course::STATUS_PUBLISHED
            : Course::STATUS_DRAFT;

        Course::create($data);

        return redirect()->route('teacher.dashboard')
            ->with('success', 'Cours créé avec succès.');
    }

    public function edit(Course $course): View
    {
        $this->authorizeOwnership($course);

        return view('teacher.course-form', [
            'course'   => $course,
            'subjects' => Subject::all(),
            'niveaux'  => Niveau::ordered()->get(),
        ]);
    }

    public function update(CourseRequest $request, Course $course): RedirectResponse
    {
        $this->authorizeOwnership($course);

        $data = $this->prepareData($request, $course);
        $data['status'] = $request->input('action') === 'publish'
            ? Course::STATUS_PUBLISHED
            : Course::STATUS_DRAFT;

        $course->update($data);

        return redirect()->route('teacher.dashboard')
            ->with('success', 'Cours mis à jour avec succès.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $this->authorizeOwnership($course);

        if ($course->pdf_path) {
            Storage::disk('public')->delete($course->pdf_path);
        }

        $course->delete();

        return redirect()->route('teacher.dashboard')
            ->with('success', 'Cours supprimé.');
    }

    public function publish(Course $course): RedirectResponse
    {
        $this->authorizeOwnership($course);
        $course->update(['status' => Course::STATUS_PUBLISHED]);

        return back()->with('success', 'Cours publié.');
    }

    // ──────────────────────────────────────────────
    // Helpers privés
    // ──────────────────────────────────────────────

    private function authorizeOwnership(Course $course): void
    {
        abort_unless($course->teacher_id === Auth::id(), 403);
    }

    private function prepareData(CourseRequest $request, ?Course $course = null): array
    {
        $data = $request->safe()->except(['pdf', 'action']);

        // Upload PDF si fourni
        if ($request->type === Course::TYPE_PDF && $request->hasFile('pdf')) {
            if ($course?->pdf_path) {
                Storage::disk('public')->delete($course->pdf_path);
            }
            $data['pdf_path'] = $request->file('pdf')->store('courses/pdfs', 'public');
        }

        // Nullifier les champs des autres types pour garder la BDD propre.
        // Évite qu'un cours converti de "live" en "pdf" garde un meet_link périmé.
        match ($request->type) {
            Course::TYPE_PDF => $data = array_merge($data, [
                'video_url'    => null,
                'meet_link'    => null,
                'scheduled_at' => null,
                'duration'     => null,
            ]),
            Course::TYPE_VIDEO => $data = array_merge($data, [
                'pdf_path'     => $course?->pdf_path, // conserver si inchangé
                'meet_link'    => null,
                'scheduled_at' => null,
                'duration'     => null,
            ]),
            Course::TYPE_LIVE => $data = array_merge($data, [
                'pdf_path'  => null,
                'video_url' => null,
            ]),
            default => null,
        };

        return $data;
    }
}
