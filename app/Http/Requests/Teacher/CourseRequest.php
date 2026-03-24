<?php

namespace App\Http\Requests\Teacher;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->role === 'teacher';
    }

    public function rules(): array
    {
        $isLive  = $this->input('type') === 'live';
        $isPdf   = $this->input('type') === 'pdf';
        $isVideo = $this->input('type') === 'video';
        $isEdit  = $this->route('course') !== null;

        return [
            'title'        => ['required', 'string', 'max:255'],
            'description'  => ['required', 'string', 'max:2000'],
            'type'         => ['required', 'in:pdf,video,live'],
            'subject_id'   => ['required', 'exists:subjects,id'],
            'niveau_id'    => ['required', 'exists:niveaux,id'],

            'pdf'          => [
                $isPdf && !$isEdit ? 'required' : 'nullable',
                'file', 'mimes:pdf', 'max:20480',
            ],

            'video_url'    => [$isVideo ? 'required' : 'nullable', 'url', 'max:500'],

            'meet_link'    => [$isLive ? 'required' : 'nullable', 'url', 'max:500'],
            'scheduled_at' => [$isLive ? 'required' : 'nullable', 'date', 'after:now'],
            'duration'     => [$isLive ? 'required' : 'nullable', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'        => 'Le titre du cours est obligatoire.',
            'description.required'  => 'La description est obligatoire.',
            'type.in'               => 'Type de contenu invalide.',
            'subject_id.required'   => 'Veuillez sélectionner une matière.',
            'subject_id.exists'     => 'Cette matière n\'existe pas.',
            'niveau_id.required'    => 'Veuillez sélectionner un niveau.',
            'niveau_id.exists'      => 'Ce niveau n\'existe pas.',
            'pdf.required'          => 'Veuillez téléverser un fichier PDF.',
            'pdf.mimes'             => 'Le fichier doit être un PDF.',
            'pdf.max'               => 'Le PDF ne doit pas dépasser 20 Mo.',
            'video_url.required'    => 'Le lien vidéo est obligatoire.',
            'video_url.url'         => 'Le lien vidéo n\'est pas valide.',
            'meet_link.required'    => 'Le lien Google Meet est obligatoire.',
            'meet_link.url'         => 'Le lien Google Meet n\'est pas valide.',
            'scheduled_at.required' => 'La date et l\'heure sont obligatoires.',
            'scheduled_at.date'     => 'La date fournie n\'est pas valide.',
            'scheduled_at.after'    => 'La session doit être planifiée dans le futur.',
            'duration.required'     => 'La durée est obligatoire.',
        ];
    }

    /**
     * Convertit les chaînes vides en null AVANT la validation.
     * Sans ça, scheduled_at = "" est stocké en BDD et Carbon::parse("") plante
     * au prochain chargement du formulaire d'édition.
     */
    protected function prepareForValidation(): void
    {
        foreach (['scheduled_at', 'meet_link', 'video_url', 'duration'] as $field) {
            if ($this->input($field) === '') {
                $this->merge([$field => null]);
            }
        }
    }
}
