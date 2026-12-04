@extends('identity.layouts.auth')

@section('title', __('auth.register.title'))

@section('content')
    <h1>{{ __('auth.register.heading') }}</h1>
    <p class="intro">{{ __('auth.register.intro') }}</p>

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

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div class="field">
            <label for="name">{{ __('auth.register.name') }}</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                maxlength="255"
                autocomplete="name"
                required
                aria-describedby="name-help"
                @error('name') aria-invalid="true" @enderror
            >
            <p id="name-help" class="help">{{ __('auth.register.name_help') }}</p>
            @error('name')
                <p class="error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="email">{{ __('auth.register.email') }}</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                maxlength="255"
                autocomplete="email"
                required
                aria-describedby="email-help"
                @error('email') aria-invalid="true" @enderror
            >
            <p id="email-help" class="help">{{ __('auth.register.email_help') }}</p>
            @error('email')
                <p class="error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password">{{ __('auth.register.password') }}</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="new-password"
                required
                aria-describedby="password-help"
                @error('password') aria-invalid="true" @enderror
            >
            <p id="password-help" class="help">{{ __('auth.register.password_help') }}</p>
            @error('password')
                <p class="error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">{{ __('auth.register.password_confirmation') }}</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                autocomplete="new-password"
                required
            >
        </div>

        <button type="submit">{{ __('auth.register.submit') }}</button>
    </form>
@endsection
