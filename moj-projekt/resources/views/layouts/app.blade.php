<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Gledališče')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2.0.6/css/pico.min.css">
    <style>
        /* Barve gledališča: žametno rdeča in zlata. */
        :root {
            --pico-font-family: "Inter", system-ui, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            --theater-red: #3b0d18;
            --theater-gold: #d4af64;
            --theater-cream: #f5f0e6;
        }
        :root:not([data-theme=dark]) {
            --pico-primary: #8c1c32;
            --pico-primary-background: #8c1c32;
            --pico-primary-border: #8c1c32;
            --pico-primary-hover: #6e1527;
            --pico-primary-hover-background: #6e1527;
            --pico-primary-hover-border: #6e1527;
            --pico-primary-underline: rgba(140, 28, 50, .5);
            --pico-primary-focus: rgba(140, 28, 50, .25);
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: "Playfair Display", Georgia, "Times New Roman", serif;
            font-weight: 700;
            letter-spacing: 0;
        }
        h1 {
            font-size: 2.4rem;
        }
        h2 {
            font-size: 1.8rem;
        }

        /* Glava v barvi zastora. */
        .site-header {
            background: var(--theater-red);
            border-bottom: 4px solid var(--theater-gold);
            margin-bottom: 2rem;
        }
        .site-header nav a {
            color: var(--theater-cream);
        }
        .site-header nav a:hover,
        .site-header nav a[aria-current=page] {
            color: var(--theater-gold);
        }
        .site-brand {
            display: flex;
            align-items: center;
            gap: .75rem;
            text-decoration: none;
        }
        .site-brand img {
            width: 44px;
            height: 44px;
        }
        .site-brand span {
            font-family: "Playfair Display", Georgia, serif;
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }
        .site-header nav ul:last-child a {
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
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

        /* Iskanje in filter zvrsti v eni vrstici. */
        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
        }
        .filters > * {
            margin-bottom: 0;
        }
        .filters input[type=search] {
            flex: 2 1 14rem;
        }
        .filters select {
            flex: 1 1 10rem;
        }
        .filters button {
            flex: 0 0 auto;
        }

        /* Oznaka zvrsti. */
        .genre {
            display: inline-block;
            padding: .1rem .55rem;
            border-radius: 1rem;
            background: rgba(212, 175, 100, .2);
            border: 1px solid rgba(212, 175, 100, .6);
            font-size: .8rem;
            white-space: nowrap;
        }

        /* Ikone stanja (»Na sporedu«). */
        .status-icon {
            vertical-align: middle;
        }
        .status-yes {
            color: #2e8b57;
        }
        .status-no {
            color: #c0392b;
        }
        .num {
            text-align: right;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <header class="site-header">
        <nav class="container">
            <ul>
                <li>
                    <a href="{{ route('shows.index') }}" class="site-brand">
                        <img src="{{ asset('images/logo.svg') }}" alt="">
                        <span>Gledališče</span>
                    </a>
                </li>
            </ul>
            <ul>
                <li>
                    <a href="{{ route('shows.index') }}" @if (request()->routeIs('shows.*')) aria-current="page" @endif>Predstave</a>
                </li>
                <li>
                    <a href="{{ route('authors.index') }}" @if (request()->routeIs('authors.*')) aria-current="page" @endif>Avtorji</a>
                </li>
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
        <small>&copy; {{ date('Y') }} Gledališče</small>
    </footer>
</body>
</html>
