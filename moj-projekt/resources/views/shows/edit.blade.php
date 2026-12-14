@extends('layouts.app')

@section('title', 'Urejanje predstave – Gledališče')

@section('content')
    <h1>Uredi predstavo: {{ $show->title }}</h1>

    <form method="POST" action="{{ route('shows.update', $show) }}" novalidate>
        @csrf
        @method('PUT')

        @include('shows._form')

        <button type="submit">Shrani spremembe</button>
    </form>

    <p><a href="{{ route('shows.show', $show) }}">Prekliči</a></p>
@endsection
