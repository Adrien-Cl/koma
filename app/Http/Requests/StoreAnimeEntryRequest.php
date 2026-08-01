<?php

namespace App\Http\Requests;

use App\Enums\AnimeStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAnimeEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mal_id' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::enum(AnimeStatus::class)],
            'score' => ['nullable', 'integer', 'between:0,10'],
            'episodes_watched' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Le statut est obligatoire.',
            'score.between' => 'La note doit être comprise entre 0 et 10.',
            'episodes_watched.min' => "Le nombre d'épisodes vus ne peut pas être négatif.",
        ];
    }
}
