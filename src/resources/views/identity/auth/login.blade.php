@extends('identity.layouts.auth')

@section('title', __('auth.login.title'))

@section('content')
    <h1>{{ __('auth.login.heading') }}</h1>
    @if(session('url.intended') && str_contains(session('url.intended'), '/lecciones/'))
        <p role="status">Inicia sesión para practicar. Volverás a la lección que elegiste.</p>
    @endif
    <p class="intro">{{ __('auth.login.intro') }}</p>

    @if (session('status'))
        <div class="status" role="status">{{ session('status') }}</div>
    @endif

    @include('identity.partials.error-summary')

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <div class="field">
            <label for="email">{{ __('auth.login.email') }}</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                maxlength="255"
                autocomplete="email"
                required
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
            >
            @error('email')
                <p id="email-error" class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password">{{ __('auth.login.password') }}</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="current-password"
                required
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
            >
            @error('password')
                <p id="password-error" class="error">{{ $message }}</p>
            @enderror
        </div>

        <p class="help">
            <a href="{{ route('password.request') }}">{{ __('auth.login.forgot_password') }}</a>
        </p>

        <button type="submit">{{ __('auth.login.submit') }}</button>
    </form>

    <p class="help">
        {{ __('auth.login.no_account') }}
        <a href="{{ route('register') }}">{{ __('auth.login.register_link') }}</a>
    </p>
@endsection
