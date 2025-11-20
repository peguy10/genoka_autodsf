<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeclarationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // On gère l'autorisation directement dans le contrôleur
    }

    public function rules(): array
    {
        return [
            'declaration_type' => 'required|in:dsf,tva,is',
            'fiscal_year' => 'required|integer|min:2020|max:' . date('Y'),
            'period' => 'required|in:Q1,Q2,Q3,Q4,M01,M02,M03,M04,M05,M06,M07,M08,M09,M10,M11,M12',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'notes' => 'nullable|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'end_date.after' => 'La date de fin doit être postérieure à la date de début.',
        ];
    }
}
