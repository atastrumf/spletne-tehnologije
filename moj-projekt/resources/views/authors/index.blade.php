@extends('layouts.app')

@section('title', 'Avtorji – Gledališče')

@section('content')
    <h1>Avtorji</h1>

    <p><a href="{{ route('authors.create') }}" role="button">Nov avtor</a></p>

    <div class="overflow-auto">
        <table>
            <thead>
                <tr>
                    <th>Ime in priimek</th>
                    <th>Narodnost</th>
                    <th>Letnica rojstva</th>
                    <th>Število predstav</th>
                    <th>Aktiven</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($authors as $author)
                    <tr>
                        <td><a href="{{ route('authors.show', $author) }}">{{ $author->fullName() }}</a></td>
                        <td>{{ $author->nationality ?? '–' }}</td>
                        <td>{{ $author->birth_year ?? '–' }}</td>
                        <td>{{ $author->shows_count }}</td>
                        <td>{{ $author->is_active ? 'da' : 'ne' }}</td>
                        <td><a href="{{ route('authors.edit', $author) }}">Uredi</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Ni še nobenega avtorja.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
