@extends('identity.layouts.auth')

@section('title', __('auth.login.title'))

@section('content')
    <h1>{{ __('auth.login.heading') }}</h1>
    <p class="intro">{{ __('auth.login.intro') }}</p>

    @if (session('status'))
        <div class="status" role="status">{{ session('status') }}</div>
    @endif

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
                @error('email') aria-invalid="true" @enderror
            >
            @error('email')
                <p class="error" role="alert">{{ $message }}</p>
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
                @error('password') aria-invalid="true" @enderror
            >
            @error('password')
                <p class="error" role="alert">{{ $message }}</p>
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
