@extends('identity.layouts.auth')

@section('title', __('auth.reset.title'))

@section('content')
    <h1>{{ __('auth.reset.heading') }}</h1>
    <p class="intro">{{ __('auth.reset.intro') }}</p>

    @if ($errors->any())
        <div class="error-summary" role="alert">
            <p>Revisa los campos marcados:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('password.store') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ old('token', $token) }}">

        <div class="field">
            <label for="email">{{ __('auth.reset.email') }}</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $email) }}"
                maxlength="255"
                autocomplete="email"
                required
                @error('email') aria-invalid="true" @enderror
            >
            @error('email')
                <p class="error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password">{{ __('auth.reset.password') }}</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="new-password"
                required
                aria-describedby="password-help"
                @error('password') aria-invalid="true" @enderror
            >
            <p id="password-help" class="help">{{ __('auth.reset.password_help') }}</p>
            @error('password')
                <p class="error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">{{ __('auth.reset.password_confirmation') }}</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit">{{ __('auth.reset.submit') }}</button>
    </form>

    <p class="help">
        <a href="{{ route('login') }}">{{ __('auth.reset.back_to_login') }}</a>
    </p>
@endsection
