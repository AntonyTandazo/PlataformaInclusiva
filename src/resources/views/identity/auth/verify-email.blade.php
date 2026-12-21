@extends('identity.layouts.auth')

@section('title', __('auth.verification.title'))

@section('content')
    <h1>{{ __('auth.verification.heading') }}</h1>
    <p class="intro">{{ __(session('mail_failed') ? 'auth.verification.address' : 'auth.verification.intro', ['email' => $email]) }}</p>

    @if (session('mail_failed'))
        <p class="error" role="alert">{{ __('auth.verification.failed') }}</p>
    @elseif (session('status'))
        <div class="status" role="status">{{ session('status') }}</div>
    @endif

    @include('identity.partials.local-mail')

    <div class="actions">
        <form action="{{ route('verification.send') }}" method="POST">
            @csrf
            <button type="submit">{{ __('auth.verification.resend') }}</button>
        </form>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="button-secondary">{{ __('auth.verification.logout') }}</button>
        </form>
    </div>
@endsection
