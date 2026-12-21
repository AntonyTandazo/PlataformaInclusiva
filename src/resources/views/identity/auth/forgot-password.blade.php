@extends('identity.layouts.auth')

@section('title', __('auth.forgot.title'))

@section('content')
    <h1>{{ __('auth.forgot.heading') }}</h1>
    <p class="intro">{{ __('auth.forgot.intro') }}</p>

    @if (session('status'))
        <div class="status" role="status">{{ session('status') }}</div>
    @endif

    @include('identity.partials.local-mail')

    @include('identity.partials.error-summary')

    <form action="{{ route('password.email') }}" method="POST">
        @csrf

        <div class="field">
            <label for="email">{{ __('auth.forgot.email') }}</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                maxlength="255"
                autocomplete="email"
                required
                @error('email') aria-describedby="email-help email-error" @else aria-describedby="email-help" @enderror
                @error('email') aria-invalid="true" @enderror
            >
            <p id="email-help" class="help">{{ __('auth.forgot.email_help') }}</p>
            @error('email')
                <p id="email-error" class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">{{ __('auth.forgot.submit') }}</button>
    </form>

    <p class="help">
        <a href="{{ route('login') }}">{{ __('auth.forgot.back_to_login') }}</a>
    </p>
@endsection
