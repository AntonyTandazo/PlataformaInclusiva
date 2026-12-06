@if ($errors->any())
    <div class="error-summary" id="error-summary" role="alert" tabindex="-1">
        <p>{{ __('auth.error_summary') }}</p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    <script>
        (() => {
            const summary = document.getElementById('error-summary');
            if (summary) summary.focus();
        })();
    </script>
@endif
