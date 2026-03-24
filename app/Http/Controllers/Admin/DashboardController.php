<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Payment;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pendingPayments = Payment::with(['user', 'niveau'])
            ->pending()
            ->latest()
            ->take(5)
            ->get();

        $recentStudents = User::with('niveau')
            ->where('role', User::ROLE_STUDENT)
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'total_students'    => User::where('role', User::ROLE_STUDENT)->count(),
            'total_teachers'    => User::where('role', User::ROLE_TEACHER)->count(),
            'total_courses'     => Course::published()->count(),
            'pending_payments'  => Payment::pending()->count(),
            'validated_payments'=> Payment::validated()->count(),
            'total_revenue'     => Payment::validated()->sum('amount'),
        ];

        return view('admin.dashboard', compact('pendingPayments', 'recentStudents', 'stats'));
    }
}
