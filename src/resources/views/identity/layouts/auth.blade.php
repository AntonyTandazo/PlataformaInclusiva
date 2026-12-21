<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('auth.register.title')) - {{ config('app.name', 'Conecta') }}</title>
    <style>
        :root {
            --text: #222a49;
            --muted: #4f4f49;
            --background: #f3f4fb;
            --surface: #ffffff;
            --border: #6b6b64;
            --accent: #4148a5;
            --accent-dark: #30367f;
            --error: #a3001b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: var(--text);
            background: var(--background);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            line-height: 1.5;
        }

        .skip-link {
            position: absolute;
            top: -100px;
            left: 1rem;
            padding: 0.75rem 1rem;
            color: #ffffff;
            background: var(--accent-dark);
            border-radius: 0.25rem;
            z-index: 10;
        }

        .skip-link:focus {
            top: 1rem;
        }

        main {
            max-width: 34rem;
            margin: 0 auto;
            padding: 2rem 1rem 3rem;
        }

        .auth-card {
            padding: 1.5rem;
            background: var(--surface);
            border: 1px solid #cbd0e6;
            box-shadow: 0 12px 40px #30367f0d;
            border-radius: 1.45rem;
        }

        h1 {
            margin: 0 0 0.5rem;
            font-size: 1.75rem;
            line-height: 1.25;
        }

        .intro {
            margin: 0 0 1.5rem;
            color: var(--muted);
        }

        .field {
            margin-bottom: 1.25rem;
        }

        label {
            display: inline-block;
            margin-bottom: 0.35rem;
            font-weight: 600;
        }

        input {
            width: 100%;
            min-height: 44px;
            padding: 0.5rem;
            color: inherit;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 0.25rem;
            font: inherit;
        }

        .help {
            margin: 0.35rem 0 0;
            color: var(--muted);
            font-size: 0.95rem;
        }

        .error {
            margin: 0.35rem 0 0;
            color: var(--error);
            font-weight: 600;
        }

        .error-summary {
            margin: 0 0 1.5rem;
            padding: 0.75rem 1rem;
            color: var(--error);
            background: #fdf0f1;
            border: 1px solid var(--error);
            border-radius: 0.25rem;
        }

        .error-summary p {
            margin: 0 0 0.5rem;
            font-weight: 700;
        }

        .error-summary ul {
            margin: 0;
            padding-left: 1.25rem;
        }

        .status {
            margin: 0 0 1.5rem;
            padding: 0.75rem 1rem;
            color: #14532d;
            background: #ecfdf3;
            border: 1px solid #14532d;
            border-radius: 0.25rem;
            font-weight: 600;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        button {
            min-height: 44px;
            padding: 0.6rem 1.1rem;
            color: #ffffff;
            background: var(--accent);
            border: 0;
            border-radius: 0.25rem;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        button:hover {
            background: var(--accent-dark);
        }

        .button-secondary {
            color: var(--text);
            background: #ffffff;
            border: 1px solid var(--border);
        }

        .button-secondary:hover {
            background: #f2f2ef;
        }

        input:focus-visible,
        button:focus-visible,
        a:focus-visible {
            outline: 3px solid var(--accent);
            outline-offset: 2px;
        }
    </style>
@include('preferences')
</head>
<body>
    <a class="skip-link" href="#main-content">{{ __('auth.skip_to_content') }}</a>

    <main id="main-content">
        <p><a href="/" style="font-weight:750;font-size:1.45rem;text-decoration:none">⠉ Conecta</a></p>
        <div class="auth-card">
            @yield('content')
        </div>
    </main>
</body>
</html>
