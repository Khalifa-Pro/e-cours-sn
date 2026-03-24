<?php

namespace App\Http\Controllers;

use App\Models\Niveau;
use App\Models\Subject;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $niveaux    = Niveau::ordered()->get();
        $subjects   = Subject::withCount('courses')->get();
        $testimonials = collect([
            ['name' => 'Fatou Diop',    'niveau' => 'Terminale', 'initials' => 'FD', 'text' => 'e-cours-sn m\'a permis d\'améliorer mes notes en mathématiques. Les sessions live sont très interactives et les professeurs sont excellents !'],
            ['name' => 'Mamadou Seck',  'niveau' => '1ère',      'initials' => 'MS', 'text' => 'Grâce à e-cours-sn, je peux réviser mes cours à tout moment. Le paiement par Wave est très pratique pour nous.'],
            ['name' => 'Aminata Fall',  'role'   => 'Parent',    'initials' => 'AF', 'text' => 'Une plateforme sérieuse et professionnelle. Mon fils a progressé significativement depuis qu\'il utilise e-cours-sn.'],
        ]);

        return view('home', compact('niveaux', 'subjects', 'testimonials'));
    }
}
