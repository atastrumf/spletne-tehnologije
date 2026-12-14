@extends('layouts.app')

@section('title', 'Predstave – Gledališče')

@section('content')
    <h1>Predstave</h1>

    <p><a href="{{ route('shows.create') }}" role="button">Nova predstava</a></p>

    <form method="GET" action="{{ route('shows.index') }}" role="search" class="filters">
        <input type="search" name="search" value="{{ request('search') }}"
               placeholder="Iskanje po naslovu" aria-label="Iskanje po naslovu">
        <select name="genre" aria-label="Zvrst">
            <option value="">vse zvrsti</option>
            @foreach (\App\Models\Show::GENRES as $code => $label)
                <option value="{{ $code }}" @selected(request('genre') === $code)>{{ $label }}</option>
            @endforeach
        </select>
        @if (request()->filled('sort'))
            <input type="hidden" name="sort" value="{{ $sort }}">
            <input type="hidden" name="direction" value="{{ $direction }}">
        @endif
        <button type="submit">Išči</button>
    </form>

    @if (request()->filled('search') || request()->filled('genre'))
        <p>
            @if (request()->filled('search'))
                Rezultati iskanja za »{{ request('search') }}«.
            @else
                Prikazane so samo izbrane predstave.
            @endif
            <a href="{{ route('shows.index') }}">Počisti filtre</a>
        </p>
    @endif

    <div class="overflow-auto">
        <table>
            <thead>
                <tr>
                    @foreach ([
                        'title' => 'Naslov',
                        'author' => 'Avtor',
                        'genre' => 'Zvrst',
                        'premiere_at' => 'Premiera',
                        'duration' => 'Trajanje',
                        'is_on_program' => 'Na sporedu',
                    ] as $column => $label)
                        @php
                            $active = $sort === $column;
                            $next = $active && $direction === 'asc' ? 'desc' : 'asc';
                        @endphp
                        <th @if ($active) aria-sort="{{ $direction === 'asc' ? 'ascending' : 'descending' }}" @endif>
                            <a href="{{ route('shows.index', array_merge(request()->except('page'), ['sort' => $column, 'direction' => $next])) }}"
                               class="sort-link">
                                {{ $label }}
                                @if ($active)
                                    <span aria-hidden="true">{{ $direction === 'asc' ? '▲' : '▼' }}</span>
                                @endif
                            </a>
                        </th>
                    @endforeach
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($shows as $show)
                    <tr>
                        <td>
                            <a href="{{ route('shows.show', $show) }}">{{ $show->title }}</a>
                            @if ($show->subtitle)
                                <br><small>{{ $show->subtitle }}</small>
                            @endif
                        </td>
                        <td>{{ $show->author?->fullName() ?? '–' }}</td>
                        <td><span class="genre">{{ $show->genreLabel() }}</span></td>
                        <td>{{ $show->premiere_at?->format('d. m. Y') ?? '–' }}</td>
                        <td class="num">{{ $show->durationLabel() }}</td>
                        <td>
                            @if ($show->is_on_program)
                                <svg class="status-icon status-yes" viewBox="0 0 24 24" width="22" height="22" role="img" aria-label="Na sporedu">
                                    <title>Na sporedu</title>
                                    <path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            @else
                                <svg class="status-icon status-no" viewBox="0 0 24 24" width="22" height="22" role="img" aria-label="Ni na sporedu">
                                    <title>Ni na sporedu</title>
                                    <path d="M7 7l10 10M17 7L7 17" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
                                </svg>
                            @endif
                        </td>
                        <td><a href="{{ route('shows.edit', $show) }}">Uredi</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            @if (request()->filled('search') || request()->filled('genre'))
                                Nobena predstava ne ustreza iskanju.
                            @else
                                Ni še nobene predstave.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($shows->total() > 0)
        <nav>
            <ul>
                <li>
                    @if ($shows->previousPageUrl())
                        <a href="{{ $shows->previousPageUrl() }}">« Prejšnja</a>
                    @else
                        <span>« Prejšnja</span>
                    @endif
                </li>
            </ul>
            <ul>
                <li>Stran {{ $shows->currentPage() }} od {{ $shows->lastPage() }}</li>
            </ul>
            <ul>
                <li>
                    @if ($shows->nextPageUrl())
                        <a href="{{ $shows->nextPageUrl() }}">Naslednja »</a>
                    @else
                        <span>Naslednja »</span>
                    @endif
                </li>
            </ul>
        </nav>
    @endif
@endsection
