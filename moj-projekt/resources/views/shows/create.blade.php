@extends('layouts.app')

@section('title', 'Nova predstava – Gledališče')

@section('content')
    <h1>Nova predstava</h1>

    <form method="POST" action="{{ route('shows.store') }}" novalidate>
        @csrf

        @include('shows._form')

        <button type="submit">Shrani</button>
    </form>

    <p><a href="{{ route('shows.index') }}">Prekliči</a></p>
@endsection
