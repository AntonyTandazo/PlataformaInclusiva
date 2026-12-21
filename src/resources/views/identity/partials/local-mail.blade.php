@if(app()->environment('local') && config('mail.default') === 'smtp' && config('mail.mailers.smtp.host') === 'mailpit')
    <aside class="status">
        @if(request()->routeIs('register'))
            <p>{{ __('auth.local_mail.register') }}</p>
        @else
            <p>{{ __('auth.local_mail.help') }}</p>
            @if(request()->routeIs('verification.notice'))
                <p>{{ __('auth.local_mail.verify') }}</p>
            @endif
            <a href="http://localhost:8025/" target="_blank" rel="noopener noreferrer">{{ __('auth.local_mail.open') }}</a>
        @endif
    </aside>
@endif
