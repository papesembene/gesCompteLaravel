<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompteRequest extends FormRequest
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
            'client_id' => 'required|uuid|exists:clients,id',
            'type' => 'required|in:cheque,epargne',
            'statut' => 'required|in:actif,inactif,bloque',
            'solde' => 'nullable|numeric|min:0',
        ];
    }

    /**
     * Messages d’erreur personnalisés.
     */
    public function messages(): array
    {
        return [
            'client_id.required' => 'Le client est obligatoire.',
            'client_id.uuid' => 'L’identifiant du client doit être un UUID valide.',
            'client_id.exists' => 'Le client sélectionné n’existe pas.',

            'type.required' => 'Le type de compte est obligatoire.',
            'type.in' => 'Le type de compte doit être soit "cheque" soit "epargne".',

            'statut.required' => 'Le statut du compte est obligatoire.',
            'statut.in' => 'Le statut doit être "actif", "inactif" ou "bloque".',

            'solde.numeric' => 'Le solde doit être un nombre.',
            'solde.min' => 'Le solde ne peut pas être négatif.',
        ];
    }
}
