<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'author_id' => ['required', Rule::exists('authors', 'id')->whereNull('deleted_at')],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'isbn' => ['required', 'digits:13', Rule::unique('books', 'isbn')->ignore($this->route('book'))],
            'language' => ['required', Rule::in(['sl', 'hr', 'en', 'de', 'it'])],
            'pages' => ['required', 'integer', 'min:1'],
            'copies' => ['required', 'integer', 'between:1,255'],
            'is_available' => ['required', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Polje :attribute je obvezno.',
            'exists' => 'Izbrani :attribute ne obstaja.',
            'isbn.unique' => 'Knjiga s tem ISBN že obstaja.',
            'isbn.digits' => 'ISBN mora imeti natanko :digits števk.',
            'integer' => 'Polje :attribute mora biti celo število.',
            'min' => 'Polje :attribute mora biti najmanj :min.',
            'between' => 'Polje :attribute mora biti med :min in :max.',
            'max' => 'Polje :attribute ima lahko največ :max znakov.',
            'date' => 'Polje :attribute ni veljaven datum.',
            'in' => 'Izbrani :attribute ni dovoljen.',
        ];
    }

    public function attributes(): array
    {
        return [
            'author_id' => 'avtor',
            'title' => 'naslov',
            'subtitle' => 'podnaslov',
            'isbn' => 'ISBN',
            'language' => 'jezik',
            'pages' => 'število strani',
            'copies' => 'število izvodov',
            'published_at' => 'datum izida',
        ];
    }
}