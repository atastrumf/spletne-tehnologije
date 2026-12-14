@extends('layouts.app')

@section('title', 'Nov avtor – Gledališče')

@section('content')
    <h1>Nov avtor</h1>

    <form method="POST" action="{{ route('authors.store') }}" novalidate>
        @csrf

        @include('authors._form')

        <button type="submit">Shrani</button>
    </form>

    <p><a href="{{ route('authors.index') }}">Prekliči</a></p>
@endsection
