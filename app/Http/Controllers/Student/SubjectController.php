<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function show(Request $request, string $subjectSlug): View
    {
        $subject = Subject::where('slug', $subjectSlug)->firstOrFail();

        $filter = $request->input('type', 'all');

        $query = Course::with('teacher')
            ->published()
            ->forSubject($subject->id);

        if (in_array($filter, [Course::TYPE_PDF, Course::TYPE_VIDEO, Course::TYPE_LIVE])) {
            $query->where('type', $filter);
        }

        $courses = $query->latest()->get();

        $upcomingSession = Course::with('teacher')
            ->upcomingLive()
            ->published()
            ->forSubject($subject->id)
            ->first();

        return view('student.subject', compact('subject', 'courses', 'filter', 'upcomingSession'));
    }
}
