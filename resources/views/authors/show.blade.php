@extends('layouts.app')

@section('title', $author->first_name . ' ' . $author->last_name . ' – Knjižnica')

@section('content')
    <h1>{{ $author->first_name }} {{ $author->last_name }}</h1>

    <dl>
        <dt><strong>E-pošta</strong></dt>
        <dd>{{ $author->email ?? '–' }}</dd>

        <dt><strong>Letnica rojstva</strong></dt>
        <dd>{{ $author->birth_year ?? '–' }}</dd>

        <dt><strong>Aktiven</strong></dt>
        <dd>{{ $author->is_active ? 'da' : 'ne' }}</dd>

        <dt><strong>Življenjepis</strong></dt>
        <dd>{{ $author->bio ?? '–' }}</dd>
    </dl>

    <h2>Knjige</h2>

    @if ($author->books->isEmpty())
        <p>Avtor še nima knjig.</p>
    @else
        <ul>
            @foreach ($author->books as $book)
                <li><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></li>
            @endforeach
        </ul>
    @endif

    <div class="grid">
        <a href="{{ route('authors.edit', $author) }}" role="button">Uredi</a>

        <form method="POST" action="{{ route('authors.destroy', $author) }}"
              onsubmit="return confirm('Ali res želite izbrisati tega avtorja?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="secondary">Izbriši</button>
        </form>
    </div>

    <p><a href="{{ route('authors.index') }}">Nazaj na seznam avtorjev</a></p>
@endsection
