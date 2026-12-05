@extends('layouts.app')

@section('title', $book->title . ' – Knjižnica')

@php
    $languages = [
        'sl' => 'slovenščina',
        'hr' => 'hrvaščina',
        'en' => 'angleščina',
        'de' => 'nemščina',
        'it' => 'italijanščina',
    ];
@endphp

@section('content')
    <h1>{{ $book->title }}</h1>
    @if ($book->subtitle)
        <p>{{ $book->subtitle }}</p>
    @endif

    <dl>
        <dt><strong>Avtor</strong></dt>
        <dd>
            @if ($book->author)
                <a href="{{ route('authors.show', $book->author) }}">
                    {{ $book->author->first_name }} {{ $book->author->last_name }}
                </a>
            @else
                –
            @endif
        </dd>

        <dt><strong>ISBN</strong></dt>
        <dd>{{ $book->isbn }}</dd>

        <dt><strong>Jezik</strong></dt>
        <dd>{{ $languages[$book->language] ?? $book->language }}</dd>

        <dt><strong>Število strani</strong></dt>
        <dd>{{ $book->pages }}</dd>

        <dt><strong>Število izvodov</strong></dt>
        <dd>{{ $book->copies }}</dd>

        <dt><strong>Na voljo za izposojo</strong></dt>
        <dd>{{ $book->is_available ? 'da' : 'ne' }}</dd>

        <dt><strong>Datum izida</strong></dt>
        <dd>{{ $book->published_at?->format('d. m. Y H:i') ?? '–' }}</dd>
    </dl>

    <div class="grid">
        <a href="{{ route('books.edit', $book) }}" role="button">Uredi</a>

        <form method="POST" action="{{ route('books.destroy', $book) }}"
              onsubmit="return confirm('Ali res želite izbrisati to knjigo?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="secondary">Izbriši</button>
        </form>
    </div>

    <p><a href="{{ route('books.index') }}">Nazaj na seznam knjig</a></p>
@endsection
