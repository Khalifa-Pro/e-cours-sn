<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $teacher = Auth::user();

        $myCourses = Course::with(['subject', 'niveau'])
            ->forTeacher($teacher->id)
            ->latest()
            ->get();

        $upcomingSessions = Course::with(['subject'])
            ->forTeacher($teacher->id)
            ->upcomingLive()          // whereNotNull déjà inclus dans le scope
            ->take(5)
            ->get();

        $stats = [
            'total_courses'     => $myCourses->count(),
            'published'         => $myCourses->where('status', Course::STATUS_PUBLISHED)->count(),
            'drafts'            => $myCourses->where('status', Course::STATUS_DRAFT)->count(),
            'upcoming_sessions' => $upcomingSessions->count(),
        ];

        return view('teacher.dashboard', compact('teacher', 'myCourses', 'upcomingSessions', 'stats'));
    }
}
