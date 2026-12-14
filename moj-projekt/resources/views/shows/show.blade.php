@extends('layouts.app')

@section('title', $show->title . ' – Gledališče')

@section('content')
    <h1>{{ $show->title }}</h1>
    @if ($show->subtitle)
        <p><em>{{ $show->subtitle }}</em></p>
    @endif

    <dl>
        <dt><strong>Avtor</strong></dt>
        <dd>
            @if ($show->author)
                <a href="{{ route('authors.show', $show->author) }}">{{ $show->author->fullName() }}</a>
            @else
                –
            @endif
        </dd>

        <dt><strong>Režija</strong></dt>
        <dd>{{ $show->director ?? '–' }}</dd>

        <dt><strong>Zvrst</strong></dt>
        <dd><span class="genre">{{ $show->genreLabel() }}</span></dd>

        <dt><strong>Oder</strong></dt>
        <dd>{{ $show->stageLabel() }}</dd>

        <dt><strong>Trajanje</strong></dt>
        <dd>{{ $show->durationLabel() }}</dd>

        <dt><strong>Cena vstopnice</strong></dt>
        <dd>{{ number_format((float) $show->ticket_price, 2, ',', '.') }} €</dd>

        <dt><strong>Premiera</strong></dt>
        <dd>{{ $show->premiere_at?->format('d. m. Y') ?? '–' }}</dd>

        <dt><strong>Na sporedu</strong></dt>
        <dd>{{ $show->is_on_program ? 'da' : 'ne' }}</dd>
    </dl>

    <div class="grid">
        <a href="{{ route('shows.edit', $show) }}" role="button">Uredi</a>

        <form method="POST" action="{{ route('shows.destroy', $show) }}"
              onsubmit="return confirm('Ali res želite izbrisati to predstavo?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="secondary">Izbriši</button>
        </form>
    </div>

    <p><a href="{{ route('shows.index') }}">Nazaj na seznam predstav</a></p>
@endsection
