@extends('layouts.app')

@section('title', 'Nova knjiga – Knjižnica')

@section('content')
    <h1>Nova knjiga</h1>

    <form method="POST" action="{{ route('books.store') }}" novalidate>
        @csrf

        @include('books._form')

        <button type="submit">Shrani</button>
    </form>

    <p><a href="{{ route('books.index') }}">Prekliči</a></p>
@endsection
