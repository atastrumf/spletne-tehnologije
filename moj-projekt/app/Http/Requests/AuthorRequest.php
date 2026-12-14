<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AuthorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('authors', 'email')->ignore($this->route('author'))],
            'birth_year' => ['nullable', 'integer', 'between:1000,'.date('Y')],
            'nationality' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Polje :attribute je obvezno.',
            'string' => 'Polje :attribute mora biti besedilo.',
            'email' => 'Polje :attribute mora biti veljaven e-poštni naslov.',
            'email.unique' => 'Avtor s tem e-poštnim naslovom že obstaja.',
            'integer' => 'Polje :attribute mora biti celo število.',
            'between' => 'Polje :attribute mora biti med :min in :max.',
            'max' => 'Polje :attribute ima lahko največ :max znakov.',
            'boolean' => 'Polje :attribute mora biti da ali ne.',
        ];
    }

    public function attributes(): array
    {
        return [
            'first_name' => 'ime',
            'last_name' => 'priimek',
            'email' => 'e-pošta',
            'birth_year' => 'letnica rojstva',
            'nationality' => 'narodnost',
            'bio' => 'življenjepis',
            'is_active' => 'aktiven',
        ];
    }
}
