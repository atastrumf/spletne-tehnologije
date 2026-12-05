@extends('layouts.app')

@section('title', 'Avtorji – Knjižnica')

@section('content')
    <h1>Avtorji</h1>

    <p><a href="{{ route('authors.create') }}" role="button">Nov avtor</a></p>

    <table>
        <thead>
            <tr>
                <th>Ime in priimek</th>
                <th>Letnica rojstva</th>
                <th>Število knjig</th>
                <th>Aktiven</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($authors as $author)
                <tr>
                    <td>
                        <a href="{{ route('authors.show', $author) }}">
                            {{ $author->first_name }} {{ $author->last_name }}
                        </a>
                    </td>
                    <td>{{ $author->birth_year ?? '–' }}</td>
                    <td>{{ $author->books_count }}</td>
                    <td>{{ $author->is_active ? 'da' : 'ne' }}</td>
                    <td><a href="{{ route('authors.edit', $author) }}">Uredi</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Ni še nobenega avtorja.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
