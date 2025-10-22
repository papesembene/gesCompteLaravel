<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à faire cette requête.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles de validation.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'nci' => 'required|string|unique:clients,nci',
            'phone' => [
                'required',
                'regex:/^(77|78|76|70)[0-9]{7}$/',
                'unique:clients,phone',
            ],
            'adress' => 'required|string',
        ];
    }

    /**
     * Messages d’erreur personnalisés.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'name.string' => 'Le nom doit être une chaîne de caractères.',
            'name.max' => 'Le nom ne peut pas dépasser 255 caractères.',

            'nci.required' => 'Le numéro de carte d’identité est obligatoire.',
            'nci.string' => 'Le NCI doit être une chaîne de caractères.',
            'nci.unique' => 'Ce NCI est déjà enregistré dans le système.',

            'phone.required' => 'Le numéro de téléphone est obligatoire.',
            'phone.regex' => 'Le numéro doit commencer par 77, 78, 76 ou 70 et contenir 9 chiffres.',
            'phone.unique' => 'Ce numéro de téléphone est déjà utilisé.',

            'adress.required' => 'L’adresse est obligatoire.',
            'adress.string' => 'L’adresse doit être une chaîne de caractères.',
        ];
    }
}
