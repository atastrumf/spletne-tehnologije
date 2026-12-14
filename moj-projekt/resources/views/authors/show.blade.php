@extends('layouts.app')

@section('title', $author->fullName() . ' – Gledališče')

@section('content')
    <h1>{{ $author->fullName() }}</h1>

    <dl>
        <dt><strong>E-pošta</strong></dt>
        <dd>{{ $author->email ?? '–' }}</dd>

        <dt><strong>Letnica rojstva</strong></dt>
        <dd>{{ $author->birth_year ?? '–' }}</dd>

        <dt><strong>Narodnost</strong></dt>
        <dd>{{ $author->nationality ?? '–' }}</dd>

        <dt><strong>Aktiven</strong></dt>
        <dd>{{ $author->is_active ? 'da' : 'ne' }}</dd>

        <dt><strong>Življenjepis</strong></dt>
        <dd>{{ $author->bio ?? '–' }}</dd>
    </dl>

    <h2>Predstave</h2>

    @if ($author->shows->isEmpty())
        <p>Avtor še nima predstav.</p>
    @else
        <ul>
            @foreach ($author->shows as $show)
                <li>
                    <a href="{{ route('shows.show', $show) }}">{{ $show->title }}</a>
                    <span class="genre">{{ $show->genreLabel() }}</span>
                    @unless ($show->is_on_program)
                        <small>(ni na sporedu)</small>
                    @endunless
                </li>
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
