<?php

namespace App\Http\Requests;

use App\Models\Show;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShowRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Za API (JSON) sta is_on_program in stage neobvezna in dobita privzeti vrednosti;
     * spletni obrazec ju vedno pošlje.
     */
    protected function prepareForValidation(): void
    {
        $this->mergeIfMissing(['is_on_program' => true, 'stage' => 'velik']);
    }

    public function rules(): array
    {
        return [
            'author_id' => ['required', Rule::exists('authors', 'id')->whereNull('deleted_at')],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'director' => ['nullable', 'string', 'max:255'],
            'genre' => ['required', Rule::in(array_keys(Show::GENRES))],
            'stage' => ['required', Rule::in(array_keys(Show::STAGES))],
            'duration' => ['required', 'integer', 'between:1,600'],
            'ticket_price' => ['required', 'numeric', 'between:0,9999.99'],
            'is_on_program' => ['required', 'boolean'],
            'premiere_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Polje :attribute je obvezno.',
            'exists' => 'Izbrani :attribute ne obstaja.',
            'integer' => 'Polje :attribute mora biti celo število.',
            'numeric' => 'Polje :attribute mora biti število.',
            'between' => 'Polje :attribute mora biti med :min in :max.',
            'max' => 'Polje :attribute ima lahko največ :max znakov.',
            'date' => 'Polje :attribute ni veljaven datum.',
            'in' => 'Izbrana vrednost za :attribute ni dovoljena.',
            'boolean' => 'Polje :attribute mora biti da ali ne.',
        ];
    }

    public function attributes(): array
    {
        return [
            'author_id' => 'avtor',
            'title' => 'naslov',
            'subtitle' => 'podnaslov',
            'director' => 'režiser',
            'genre' => 'zvrst',
            'stage' => 'oder',
            'duration' => 'trajanje',
            'ticket_price' => 'cena vstopnice',
            'is_on_program' => 'na sporedu',
            'premiere_at' => 'datum premiere',
        ];
    }
}
