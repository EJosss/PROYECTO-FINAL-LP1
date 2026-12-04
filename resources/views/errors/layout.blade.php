<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('code') | @yield('title') | RE/MAX Zona</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f4f7fb;
            color: #10243e;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background: #1b2e4b;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand {
            background: #ffffff;
            padding: .35rem .75rem;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }
        .brand img { height: 40px; width: auto; display: block; }
        main {
            flex: 1;
            display: grid;
            place-items: center;
            padding: 2rem 1rem;
        }
        .card {
            background: #ffffff;
            border: 1px solid #dbe4f0;
            border-radius: 16px;
            padding: 2.5rem 2rem;
            max-width: 520px;
            width: 100%;
            text-align: center;
            box-shadow: 0 12px 30px rgba(16, 36, 62, 0.08);
        }
        .code {
            display: inline-block;
            font-size: .85rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #dc1c2e;
            background: #fdecef;
            padding: .35rem .8rem;
            border-radius: 999px;
            margin-bottom: 1rem;
        }
        h1 {
            font-size: 1.75rem;
            color: #003da5;
            margin-bottom: .75rem;
        }
        p {
            color: #4a5d75;
            line-height: 1.6;
            margin-bottom: 1.75rem;
        }
        .actions {
            display: flex;
            gap: .75rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-block;
            padding: .75rem 1.35rem;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: opacity .15s ease;
        }
        .btn:hover { opacity: .9; }
        .btn-primary { background: #003da5; color: #ffffff; }
        .btn-outline { background: #ffffff; color: #003da5; border: 1.5px solid #003da5; }
        footer {
            text-align: center;
            padding: 1rem;
            font-size: .85rem;
            color: #6b7c93;
        }
    </style>
</head>
<body>
    <header>
        <a class="brand" href="{{ url('/') }}" aria-label="RE/MAX Zona, volver al inicio">
            <img src="{{ asset('images/CONTENEDOR.png') }}" alt="RE/MAX Zona">
        </a>
    </header>
    <main>
        <section class="card">
            <span class="code">Error @yield('code')</span>
            <h1>@yield('heading')</h1>
            <p>@yield('message')</p>
            <div class="actions">
                <a class="btn btn-primary" href="{{ url('/') }}">Ir al inicio</a>
                <a class="btn btn-outline" href="{{ url('/propiedades') }}">Ver propiedades</a>
            </div>
        </section>
    </main>
    <footer>© {{ date('Y') }} RE/MAX Zona Inmobiliaria</footer>
</body>
</html>
