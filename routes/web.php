<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\SubjectController;
use App\Http\Controllers\Student\CourseController as StudentCourse;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboard;
use App\Http\Controllers\Teacher\CourseController as TeacherCourse;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\PaymentManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\FileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ──────────────────────────────────────────────
// Pages publiques
// ──────────────────────────────────────────────

// ──────────────────────────────────────────────
// Authentification
// ──────────────────────────────────────────────
Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/connexion', [LoginController::class, 'showForm'])->name('login');
Route::get('/inscription', [RegisterController::class, 'showForm'])->name('register');
Route::post('/connexion', [LoginController::class, 'login'])->name('login.post');

Route::post('/inscription', [RegisterController::class, 'register'])->name('register.post');

Route::get('/paiement', [PaymentController::class, 'showForm'])->name('payment.form');
Route::post('/paiement', [PaymentController::class, 'store'])->name('payment.store');
Route::get('/confirmation', [PaymentController::class, 'confirmation'])->name('payment.confirmation');

// ──────────────────────────────────────────────
// Fichiers sécurisés (pas de symlink requis)
// ──────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    // PDF d'un cours — affichage inline dans le navigateur
    Route::get('/fichiers/cours/{course}/pdf',
        [FileController::class, 'coursePdf'])->name('file.course.pdf');

    // PDF d'un cours — téléchargement forcé
    Route::get('/fichiers/cours/{course}/telecharger',
        [FileController::class, 'coursePdfDownload'])->name('file.course.pdf.download');

    // Preuve de paiement — admins uniquement
    Route::get('/fichiers/paiement/{payment}/preuve',
        [FileController::class, 'paymentProof'])->name('file.payment.proof');
});



Route::post('/deconnexion', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ──────────────────────────────────────────────
// Espace Élève
// ──────────────────────────────────────────────
Route::prefix('eleve')->name('student.')->middleware(['auth', 'role:student'])->group(function () {
    Route::get('/tableau-de-bord', [StudentDashboard::class, 'index'])->name('dashboard');
    Route::get('/matiere/{subjectSlug}', [SubjectController::class, 'show'])->name('subject.show');
    Route::get('/cours/{course}', [StudentCourse::class, 'show'])->name('course.show');
});

// ──────────────────────────────────────────────
// Espace Professeur
// ──────────────────────────────────────────────
Route::prefix('professeur')->name('teacher.')->middleware(['auth', 'role:teacher'])->group(function () {
    Route::get('/tableau-de-bord', [TeacherDashboard::class, 'index'])->name('dashboard');

    Route::prefix('cours')->name('course.')->group(function () {
        Route::get('/nouveau', [TeacherCourse::class, 'create'])->name('create');
        Route::post('/nouveau', [TeacherCourse::class, 'store'])->name('store');
        Route::get('/modifier/{course}', [TeacherCourse::class, 'edit'])->name('edit');
        Route::put('/modifier/{course}', [TeacherCourse::class, 'update'])->name('update');
        Route::delete('/{course}', [TeacherCourse::class, 'destroy'])->name('destroy');
        Route::patch('/{course}/publier', [TeacherCourse::class, 'publish'])->name('publish');
    });
});

// ──────────────────────────────────────────────
// Espace Administrateur
// ──────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/tableau-de-bord', [AdminDashboard::class, 'index'])->name('dashboard');

    // Paiements
    Route::prefix('paiements')->name('payment.')->group(function () {
        Route::get('/', [PaymentManagementController::class, 'index'])->name('index');
        Route::patch('/{payment}/rejeter', [PaymentManagementController::class, 'reject'])->name('reject');
        Route::patch('/{payment}/approuver', [PaymentManagementController::class, 'approuver'])->name('approuver');
    });

    // Gestion élèves & professeurs
    Route::prefix('utilisateurs')->name('user.')->group(function () {
        Route::get('/eleves', [UserManagementController::class, 'students'])->name('students');
        Route::get('/professeurs', [UserManagementController::class, 'teachers'])->name('teachers');
        Route::delete('/{user}', [UserManagementController::class, 'destroy'])->name('destroy');
    });
});
