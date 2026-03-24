<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Niveau;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function showForm(): View
    {
        $niveaux = Niveau::ordered()->get();
        return view('auth.register', compact('niveaux'));
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'first_name'     => $request->first_name,
            'last_name'      => $request->last_name,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'password'       => Hash::make($request->password),
            'role'           => User::ROLE_STUDENT,
            'niveau_id'      => $request->niveau_id,
            'payment_status' => 'pending',
        ]);

        session()->put('registration', [
            'user_id'    => $user->id,
            'first_name' => $user->first_name,
            'last_name'  => $user->last_name,
            'email'      => $user->email,
            'niveau_id'  => $user->niveau_id,
        ]);

        return redirect()->route('payment.form');
    }
}
