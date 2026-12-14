@extends('layouts.app')

@section('title', 'Urejanje avtorja – Gledališče')

@section('content')
    <h1>Uredi avtorja: {{ $author->fullName() }}</h1>

    <form method="POST" action="{{ route('authors.update', $author) }}" novalidate>
        @csrf
        @method('PUT')

        @include('authors._form')

        <button type="submit">Shrani spremembe</button>
    </form>

    <p><a href="{{ route('authors.show', $author) }}">Prekliči</a></p>
@endsection
