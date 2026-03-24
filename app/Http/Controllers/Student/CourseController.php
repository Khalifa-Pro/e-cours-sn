<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function show(Course $course): View
    {
        abort_unless($course->isPublished(), 404);

        $course->load(['subject', 'teacher', 'niveau']);

        return view('student.course', compact('course'));
    }
}
