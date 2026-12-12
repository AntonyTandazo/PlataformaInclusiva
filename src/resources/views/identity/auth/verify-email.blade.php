@extends('identity.layouts.auth')

@section('title', __('auth.verification.title'))

@section('content')
    <h1>{{ __('auth.verification.heading') }}</h1>
    <p class="intro">{{ __('auth.verification.intro', ['email' => $email]) }}</p>

    @if (session('status'))
        <div class="status" role="status">{{ session('status') }}</div>
    @endif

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
