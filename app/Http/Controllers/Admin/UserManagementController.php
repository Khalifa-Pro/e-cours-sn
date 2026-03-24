<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function students(): View
    {
        $students = User::with('niveau')
            ->where('role', User::ROLE_STUDENT)
            ->latest()
            ->paginate(20);

        return view('admin.students', compact('students'));
    }

    public function teachers(): View
    {
        $teachers = User::withCount('courses')
            ->where('role', User::ROLE_TEACHER)
            ->latest()
            ->paginate(20);

        return view('admin.teachers', compact('teachers'));
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403, 'Impossible de supprimer un administrateur.');

        $user->delete();

        return back()->with('success', 'Utilisateur supprimé.');
    }
}
