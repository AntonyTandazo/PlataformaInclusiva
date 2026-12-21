<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('profile.title') }} - {{ config('app.name', 'Conecta') }}</title>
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
            --success: #1f6b2b;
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
            max-width: 42rem;
            margin: 0 auto;
            padding: 2rem 1rem 3rem;
        }

        h1 {
            margin: 0 0 0.5rem;
            font-size: 1.75rem;
            line-height: 1.25;
        }

        .intro {
            margin: 0 0 2rem;
            color: var(--muted);
        }

        fieldset {
            margin: 0 0 1.5rem;
            padding: 1rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 0.5rem;
        }

        legend {
            padding: 0 0.25rem;
            font-weight: 700;
        }

        .field {
            margin-bottom: 1.25rem;
        }

        .field:last-child {
            margin-bottom: 0;
        }

        label {
            display: inline-block;
            margin-bottom: 0.35rem;
            font-weight: 600;
        }

        input[type="text"],
        select {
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

        .checkbox-row {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            min-height: 44px;
            padding: 0.35rem 0;
        }

        .checkbox-row input {
            width: 1.25rem;
            height: 1.25rem;
            margin-top: 0.2rem;
            flex: 0 0 auto;
        }

        .checkbox-row label {
            margin: 0;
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

        input:focus-visible,
        select:focus-visible,
        button:focus-visible,
        a:focus-visible {
            outline: 3px solid var(--accent);
            outline-offset: 2px;
        }

        .status {
            margin: 0 0 1.5rem;
            padding: 0.75rem 1rem;
            color: var(--success);
            background: #edf7ed;
            border: 1px solid var(--success);
            border-radius: 0.25rem;
        }
        fieldset { min-width: 0; border-radius: 1rem; border-color: #b6bdd9; }
        main { overflow-wrap: anywhere; }
        a { color: var(--accent); font-weight: 650; }
        .examples { display: grid; gap: .6rem; padding: 0; list-style: none; }
        .examples li { display:flex; flex-wrap:wrap; gap:.4rem 1rem; align-items:center;
            padding:.75rem; border-radius:.7rem; border:2px solid #d8dcef; }
        .examples strong { min-width: 7rem; }
        .examples [aria-current=true] { background:#ecedff; border-color:var(--accent); }
        .examples [aria-current=false] em { display:none; }
        .examples em { margin-left:auto; font-weight:650; font-style:normal; color:var(--accent); }
        .examples li { font-size: medium; }
        .examples strong, .examples em { font-size:1rem; }
        .examples span { line-height:1.5; }
        .save-options { display:flex; gap:1rem; flex-wrap:wrap; }
        .save-options button { flex:1 1 12rem; width:auto; border-radius:.75rem; }
        .save-options .secondary { color:var(--accent); border:2px solid currentColor; background:white; }
        .status a { display:inline-block; margin:.5rem 0 0; }
        .status:focus { outline:3px solid var(--success); outline-offset:3px; }
    </style>
@include('preferences')
</head>
<body>
    <a class="skip-link" href="#main-content">{{ __('auth.skip_to_content') }}</a>

    <main id="main-content">
        <h1>{{ __('profile.heading') }}</h1>
        <p class="intro">{{ __('profile.intro') }}</p>

        @if (session('status'))
            <div class="status" role="status" tabindex="-1" autofocus>
                <strong>{{ session('status') }}</strong><br>
                <a href="{{ route('home') }}">{{ __('profile.actions.courses') }} →</a>
            </div>
        @else
            <p><a href="{{ route('home') }}">{{ __('profile.actions.courses') }} →</a></p>
        @endif

        @include('identity.partials.error-summary')
        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <fieldset>
                <legend>{{ __('profile.sections.identity') }}</legend>

                <div class="field">
                    <label for="display_name">{{ __('profile.fields.display_name') }}</label>
                    <input
                        type="text"
                        id="display_name"
                        name="display_name"
                        value="{{ old('display_name', $profile->display_name) }}"
                        maxlength="50"
                        @error('display_name') aria-describedby="display_name-help display_name-error" @else aria-describedby="display_name-help" @enderror
                        @error('display_name') aria-invalid="true" @enderror
                    >
                    <p id="display_name-help" class="help">{{ __('profile.fields.display_name_help') }}</p>
                    @error('display_name')
                        <p id="display_name-error" class="error" role="alert">{{ $message }}</p>
                    @enderror
                </div>
            </fieldset>

            <fieldset @error('accessibility_preferences') aria-describedby="accessibility_preferences-error" @enderror>
                <legend>{{ __('profile.sections.accessibility') }}</legend>

                @error('accessibility_preferences')
                    <p id="accessibility_preferences-error" class="error" role="alert">{{ $message }}</p>
                @enderror

                <div class="checkbox-row">
                    <input type="hidden" name="accessibility_preferences[high_contrast]" value="0">
                    <input
                        type="checkbox"
                        id="high_contrast"
                        name="accessibility_preferences[high_contrast]"
                        value="1"
                        @error('accessibility_preferences.high_contrast') aria-describedby="high_contrast-help high_contrast-error" @else aria-describedby="high_contrast-help" @enderror
                        @error('accessibility_preferences.high_contrast') aria-invalid="true" @enderror
                        @checked(old('accessibility_preferences.high_contrast', $preferences['high_contrast']))
                    >
                    <div>
                        <label for="high_contrast">{{ __('profile.fields.high_contrast') }}</label>
                        <p id="high_contrast-help" class="help">{{ __('profile.fields.high_contrast_help') }}</p>
                        @error('accessibility_preferences.high_contrast')
                            <p id="high_contrast-error" class="error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="field">
                    <label for="font_size">{{ __('profile.fields.font_size') }}</label>
                    @php($selectedFontSize = old('accessibility_preferences.font_size', $preferences['font_size']))
                    <select
                        id="font_size"
                        name="accessibility_preferences[font_size]"
                        @error('accessibility_preferences.font_size') aria-describedby="font_size-help font_size-error" @else aria-describedby="font_size-help" @enderror
                        @error('accessibility_preferences.font_size') aria-invalid="true" @enderror
                    >
                        @foreach (__('profile.font_size_options') as $value => $label)
                            <option value="{{ $value }}" @selected($selectedFontSize === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p id="font_size-help" class="help">{{ __('profile.fields.font_size_help') }}</p>
                    <ul class="examples" aria-label="{{ __('profile.sample_label') }}">
                        @foreach (__('profile.font_size_options') as $value => $label)
                            <li data-size="{{ $value }}" aria-current="{{ $selectedFontSize === $value ? 'true' : 'false' }}">
                                <strong>{{ $label }}</strong>
                                <span style="font-size:{{ ['normal'=>'medium','large'=>'1.2em','extra_large'=>'1.45em'][$value] }}">{{ __('profile.sample') }}</span>
                                <em>{{ __('profile.selected') }} ✓</em>
                            </li>
                        @endforeach
                    </ul>
                    <script>
                        const sizeSelect = document.getElementById('font_size');
                        sizeSelect.addEventListener('change', () => {
                            document.querySelectorAll('[data-size]').forEach(item => {
                                item.setAttribute('aria-current', String(item.dataset.size === sizeSelect.value));
                            });
                        });
                    </script>
                    @error('accessibility_preferences.font_size')
                        <p id="font_size-error" class="error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="checkbox-row">
                    <input type="hidden" name="accessibility_preferences[reduce_motion]" value="0">
                    <input
                        type="checkbox"
                        id="reduce_motion"
                        name="accessibility_preferences[reduce_motion]"
                        value="1"
                        @error('accessibility_preferences.reduce_motion') aria-describedby="reduce_motion-help reduce_motion-error" @else aria-describedby="reduce_motion-help" @enderror
                        @error('accessibility_preferences.reduce_motion') aria-invalid="true" @enderror
                        @checked(old('accessibility_preferences.reduce_motion', $preferences['reduce_motion']))
                    >
                    <div>
                        <label for="reduce_motion">{{ __('profile.fields.reduce_motion') }}</label>
                        <p id="reduce_motion-help" class="help">{{ __('profile.fields.reduce_motion_help') }}</p>
                        @error('accessibility_preferences.reduce_motion')
                            <p id="reduce_motion-error" class="error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </fieldset>

            <div class="save-options">
                <button type="submit" class="secondary">{{ __('profile.actions.save') }}</button>
                <button type="submit" name="continue_to_courses" value="1">{{ __('profile.actions.continue') }}</button>
            </div>
        </form>
    </main>
</body>
</html>
