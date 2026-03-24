<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Subject;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user()->load('niveau');

        $upcomingSessions = Course::with(['subject', 'teacher'])
            ->upcomingLive()
            ->published()
            ->take(3)
            ->get();

        $recentCourses = Course::with(['subject', 'teacher'])
            ->published()
            ->latest()
            ->take(3)
            ->get();

        $subjects = Subject::withCount([
            'courses' => fn ($q) => $q->published(),
        ])->get();

        return view('student.dashboard', compact(
            'user',
            'upcomingSessions',
            'recentCourses',
            'subjects',
        ));
    }
}
