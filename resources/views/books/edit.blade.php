@extends('layouts.app')

@section('title', 'Urejanje knjige – Knjižnica')

@section('content')
    <h1>Uredi knjigo: {{ $book->title }}</h1>

    <form method="POST" action="{{ route('books.update', $book) }}" novalidate>
        @csrf
        @method('PUT')

        @include('books._form')

        <button type="submit">Shrani spremembe</button>
    </form>

    <p><a href="{{ route('books.show', $book) }}">Prekliči</a></p>
@endsection
