<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Niveau;
use App\Models\Payment;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Niveaux ────────────────────────────────
        $niveaux = [
            ['slug' => '6eme',      'name' => '6ème',      'price' => 15000, 'order' => 1],
            ['slug' => '5eme',      'name' => '5ème',      'price' => 15000, 'order' => 2],
            ['slug' => '4eme',      'name' => '4ème',      'price' => 16000, 'order' => 3],
            ['slug' => '3eme',      'name' => '3ème',      'price' => 16000, 'order' => 4],
            ['slug' => '2nde',      'name' => '2nde',      'price' => 18000, 'order' => 5],
            ['slug' => '1ere',      'name' => '1ère',      'price' => 18000, 'order' => 6],
            ['slug' => 'terminale', 'name' => 'Terminale', 'price' => 20000, 'order' => 7],
        ];

        foreach ($niveaux as $n) {
            Niveau::firstOrCreate(['slug' => $n['slug']], $n);
        }

        // ── Matières (Subjects) ────────────────────
        $subjects = [
            ['slug' => 'maths',     'name' => 'Mathématiques',       'icon' => '📐', 'color' => '#1B4F8A'],
            ['slug' => 'francais',  'name' => 'Français',             'icon' => '📖', 'color' => '#DC3545'],
            ['slug' => 'physique',  'name' => 'Physique-Chimie',      'icon' => '⚗️',  'color' => '#28A745'],
            ['slug' => 'svt',       'name' => 'SVT',                  'icon' => '🧬', 'color' => '#17A2B8'],
            ['slug' => 'histoire',  'name' => 'Histoire-Géographie',  'icon' => '🌍', 'color' => '#FFC107'],
            ['slug' => 'anglais',   'name' => 'Anglais',              'icon' => '🇬🇧', 'color' => '#6C757D'],
            ['slug' => 'philo',     'name' => 'Philosophie',          'icon' => '💭', 'color' => '#6F42C1'],
        ];

        foreach ($subjects as $s) {
            Subject::firstOrCreate(['slug' => $s['slug']], $s);
        }

        // ── Utilisateurs de démo ───────────────────
        $admin = User::firstOrCreate(['email' => 'admin@ecours.sn'], [
            'first_name'     => 'Admin',
            'last_name'      => 'ECours',
            'phone'          => '+221 33 000 00 00',
            'password'       => Hash::make('password'),
            'role'           => User::ROLE_ADMIN,
            'payment_status' => 'validated',
        ]);

        $teacher = User::firstOrCreate(['email' => 'prof.diadhiou@ecours.sn'], [
            'first_name'     => 'Moussa',
            'last_name'      => 'Ndiaye',
            'phone'          => '+221 77 111 22 33',
            'password'       => Hash::make('password'),
            'role'           => User::ROLE_TEACHER,
            'payment_status' => 'validated',
        ]);

        $terminale = Niveau::where('slug', 'terminale')->first();
        $student = User::firstOrCreate(['email' => 'fatou.diop@ecours.sn'], [
            'first_name'     => 'Fatou',
            'last_name'      => 'Diop',
            'phone'          => '+221 77 123 45 67',
            'password'       => Hash::make('password'),
            'role'           => User::ROLE_STUDENT,
            'niveau_id'      => $terminale->id,
            'payment_status' => 'validated',
        ]);

        // ── Cours de démo ─────────────────────────
        $maths   = Subject::where('slug', 'maths')->first();
        $histoire = Subject::where('slug', 'histoire')->first();
        $svt     = Subject::where('slug', 'svt')->first();
        $n3eme   = Niveau::where('slug', '3eme')->first();
        $n2nde   = Niveau::where('slug', '2nde')->first();
        $n5eme   = Niveau::where('slug', '5eme')->first();

        Course::firstOrCreate(
            ['title' => 'Les équations du second degré'],
            [
                'description' => 'Comprendre et résoudre les équations du second degré avec le discriminant',
                'type'        => Course::TYPE_PDF,
                'status'      => Course::STATUS_PUBLISHED,
                'subject_id'  => $maths->id,
                'niveau_id'   => $n3eme->id,
                'teacher_id'  => $teacher->id,
            ]
        );

        Course::firstOrCreate(
            ['title' => 'La révolution française'],
            [
                'description' => 'Les causes et conséquences de la révolution française de 1789',
                'type'        => Course::TYPE_VIDEO,
                'status'      => Course::STATUS_PUBLISHED,
                'subject_id'  => $histoire->id,
                'niveau_id'   => $n2nde->id,
                'teacher_id'  => $teacher->id,
                'video_url'   => 'https://www.youtube.com/watch?v=Tgg78QoibSw&list=PL7ATDiY5cSvJkdUR7HuRaXNbRqSU8hT6y',
            ]
        );

        Course::firstOrCreate(
            ['title' => 'Session Live - Les fonctions exponentielles'],
            [
                'description'  => 'Session interactive sur les propriétés des fonctions exponentielles',
                'type'         => Course::TYPE_LIVE,
                'status'       => Course::STATUS_PUBLISHED,
                'subject_id'   => $maths->id,
                'niveau_id'    => $terminale->id,
                'teacher_id'   => $teacher->id,
                'meet_link'    => 'https://meet.google.com/zsx-dqtw-bwg',
                'scheduled_at' => now()->addDays(2)->setHour(15)->setMinute(0),
                'duration'     => '1h30',
            ]
        );

        Course::firstOrCreate(
            ['title' => 'La photosynthèse'],
            [
                'description' => 'Mécanisme de la photosynthèse chez les plantes',
                'type'        => Course::TYPE_PDF,
                'status'      => Course::STATUS_PUBLISHED,
                'subject_id'  => $svt->id,
                'niveau_id'   => $n5eme->id,
                'teacher_id'  => $teacher->id,
            ]
        );

        // ── Paiement de démo ───────────────────────
        Payment::firstOrCreate(
            ['transaction_id' => 'WV123456789'],
            [
                'user_id'    => $student->id,
                'niveau_id'  => $terminale->id,
                'operator'   => Payment::OPERATOR_WAVE,
                'amount'     => 20000,
                'status'     => Payment::STATUS_VALIDATED,
                'validated_at' => now(),
                'validated_by' => $admin->id,
            ]
        );
    }
}
