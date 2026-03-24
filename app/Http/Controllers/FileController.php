<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Payment;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Sert les fichiers stockés dans storage/app/public de façon sécurisée,
 * sans dépendre du lien symbolique public/storage.
 *
 * Fonctionne sous Laragon, WAMP, XAMPP, et en production.
 */
class FileController extends Controller
{
    /**
     * Affiche / télécharge le PDF d'un cours (élèves authentifiés avec paiement validé).
     */
    public function coursePdf(Course $course)
    {
        abort_unless($course->isPublished(), 404);
        abort_unless($course->isPdf() && $course->pdf_path, 404);

        $user = Auth::user();
        abort_unless(
            $user->isTeacher() || $user->isAdmin() || $user->isPaymentValidated(),
            403,
            'Accès réservé aux élèves dont le paiement est validé.'
        );

        $path = storage_path('app/public/' . $course->pdf_path);
        abort_unless(file_exists($path), 404, 'Fichier introuvable.');

        return response()->file($path, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
        ]);
    }

    /**
     * Télécharge le PDF d'un cours (force le téléchargement).
     */
    public function coursePdfDownload(Course $course)
    {
        abort_unless($course->isPublished(), 404);
        abort_unless($course->isPdf() && $course->pdf_path, 404);

        $user = Auth::user();
        abort_unless(
            $user->isTeacher() || $user->isAdmin() || $user->isPaymentValidated(),
            403
        );

        $path = storage_path('app/public/' . $course->pdf_path);
        abort_unless(file_exists($path), 404);

        return response()->download($path, $course->title . '.pdf');
    }

    /**
     * Affiche la preuve de paiement (admins uniquement).
     */
    public function paymentProof(Payment $payment)
    {
        abort_unless(Auth::user()->isAdmin(), 403);
        abort_unless($payment->proof_path, 404);

        $path = storage_path('app/public/' . $payment->proof_path);
        abort_unless(file_exists($path), 404, 'Fichier introuvable.');

        // Détecter le type MIME
        $mime = mime_content_type($path) ?: 'image/jpeg';

        return response()->file($path, [
            'Content-Type' => $mime,
        ]);
    }
}
