<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Knjižnica')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2.0.6/css/pico.min.css">
    <style>
        /* Pisave usklajene z logotipom: Cormorant Garamond za naslove, Inter za besedilo. */
        :root {
            --pico-font-family: "Inter", system-ui, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: "Cormorant Garamond", Georgia, "Times New Roman", serif;
            font-weight: 600;
            letter-spacing: 0;
        }
        h1 {
            font-size: 2.6rem;
        }
        h2 {
            font-size: 2rem;
        }
        /* Glave stolpcev, po katerih lahko razvrščamo. */
        .sort-link {
            color: inherit;
            text-decoration: none;
            white-space: nowrap;
        }
        .sort-link:hover {
            text-decoration: underline;
        }
        .sort-link span {
            font-size: 0.7em;
        }
        /* Ikone stanja (npr. »Na voljo« v seznamu knjig). */
        .status-icon {
            vertical-align: middle;
        }
        .status-yes {
            color: #2e8b57;
        }
        .status-no {
            color: #c0392b;
        }
        /* Kot napis »KNJIŽNICA« v logotipu: velike razprte črke. */
        .site-header nav ul:last-child a {
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
        }

        /* Glava v barvi ozadja logotipa (#1f2a44), da se logotip zlije z njo. */
        .site-header {
            background: #1f2a44;
            margin-bottom: 2rem;
        }
        .site-header nav a {
            color: #f5f0e6;
        }
        .site-header nav a:hover {
            color: #d4af64;
        }
        /* Ime avtorja poleg logotipa. */
        .site-author {
            color: #d4af64;
            font-size: 0.85rem;
        }
        /* Logotip ima okoli sebe veliko praznega prostora; okvir ga obreže. */
        .site-logo {
            display: block;
            width: 244px;
            height: 66px;
            overflow: hidden;
            padding: 0;
        }
        .site-logo img {
            height: 190px;
            width: auto;
            max-width: none;
            margin: -64px 0 0 -72px;
        }
    </style>
</head>
<body>
    <header class="site-header">
        <nav class="container">
            <ul>
                <li>
                    <a href="{{ route('books.index') }}" class="site-logo">
                        <img src="{{ asset('images/logo.png') }}" alt="Knjižnica Alma Mater">
                    </a>
                </li>
                <li class="site-author">Nejc Maleš</li>
            </ul>
            <ul>
                <li><a href="{{ route('books.index') }}">Knjige</a></li>
                <li><a href="{{ route('authors.index') }}">Avtorji</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        @if (session('success'))
            <article>
                <p>{{ session('success') }}</p>
            </article>
        @endif

        @yield('content')
    </main>

    <footer class="container">
        <hr>
        <small>&copy; {{ date('Y') }} Knjižnica</small>
    </footer>
</body>
</html>
