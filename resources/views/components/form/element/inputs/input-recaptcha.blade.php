{{-- input-recaptcha.tsx: Google reCAPTCHA v2 checkbox / v3 invisible token, InputError. Renders nothing when captcha is disabled. --}}
@php
    $__captcha = \App\Support\Recaptcha::frontendConfig();
@endphp
@if ($__captcha['enabled'])
    <div class="mb-4 space-y-1">
        @if ($__captcha['version'] === 'v2')
            {{-- Auto-rendered by api.js; the widget posts its own g-recaptcha-response field. --}}
            <div class="g-recaptcha" data-sitekey="{{ $__captcha['siteKey'] }}"></div>
        @else
            <input type="hidden" name="{{ $name }}" value="" data-recaptcha-v3>
        @endif
        @include($__formTheme . '.inputs.partials.field-error')
    </div>

    @once
        @if ($__captcha['version'] === 'v2')
            <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        @else
            <script src="https://www.google.com/recaptcha/api.js?render={{ urlencode($__captcha['siteKey']) }}"></script>
            <script>
                // Fetch a fresh v3 token right before any form holding a [data-recaptcha-v3] field submits.
                document.addEventListener('submit', function (event) {
                    var form = event.target;
                    var input = form.querySelector ? form.querySelector('input[data-recaptcha-v3]') : null;
                    if (!input || form.dataset.recaptchaReady === '1' || !window.grecaptcha) {
                        return;
                    }
                    event.preventDefault();
                    window.grecaptcha.ready(function () {
                        window.grecaptcha.execute(@js($__captcha['siteKey']), { action: 'contact' }).then(function (token) {
                            input.value = token;
                            form.dataset.recaptchaReady = '1';
                            form.submit();
                        });
                    });
                }, true);
            </script>
        @endif
    @endonce
@endif
