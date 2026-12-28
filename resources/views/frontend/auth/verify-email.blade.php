@php
  $emailValue = (string) old('email', $email);
  $codeLength = (int) config('security.email_verification.code_length', 6);
  $oldCode = preg_replace('/\D+/', '', (string) old('code', ''));
  $maskedEmail = '';
  if (is_string($emailValue) && filter_var($emailValue, FILTER_VALIDATE_EMAIL)) {
      [$local, $domain] = explode('@', $emailValue, 2);
      $maskedEmail = mb_substr($local, 0, 1).'***@'.$domain;
  }
  $showEmailField = $maskedEmail === '' || $errors->has('email');
@endphp
@extends('frontend.layouts.guest')

@section('title', __('frontend.auth.verify_title'))

@section('content')
<main class="oriel-home oriel-verify">
    <section class="oriel-verify__section">
        <div class="oriel-verify__card">
            <div class="oriel-verify__icon" aria-hidden="true">
                <svg viewBox="0 0 72 72" fill="none">
                    <path d="M14 22.5h36.5A5.5 5.5 0 0 1 56 28v22.5A5.5 5.5 0 0 1 50.5 56H14a5.5 5.5 0 0 1-5.5-5.5V28A5.5 5.5 0 0 1 14 22.5Z" stroke="#1b6b56" stroke-width="2.4" stroke-linejoin="round"/>
                    <path d="M10.2 25.4 32.2 41.2 54.4 25.4" stroke="#1b6b56" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="52" cy="50" r="11" fill="#e7f3ea" stroke="#1b6b56" stroke-width="2"/>
                    <path d="M47.2 50.2 50.4 53.4 57 46.6" stroke="#1b6b56" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M58.5 16.5 60 13M63.8 19.2 67 18M60.6 22.8 62.4 25.4" stroke="#8fbfa8" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>

            <h1>{{ __('frontend.auth.verify_title') }}</h1>
            <p class="oriel-verify__lead">{{ __('frontend.auth.verify_subtitle') }}</p>

            @if ($maskedEmail !== '')
              <p class="oriel-verify__email" id="verifyMaskedEmail">{{ $maskedEmail }}</p>
            @endif

            <button type="button" class="oriel-verify__change" id="verifyChangeEmail">
                {{ __('frontend.auth.verify_change_email') }}
            </button>

            @if (session('success'))
              <div class="oriel-verify__notice oriel-verify__notice--success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
              <div class="oriel-verify__notice oriel-verify__notice--error">
                @foreach ($errors->all() as $error)
                  <div>{{ $error }}</div>
                @endforeach
              </div>
            @endif

            <form method="post" action="{{ route('frontend.auth.verify-email.submit') }}" id="verifyEmailForm" novalidate>
                @csrf
                <div class="oriel-verify__email-edit" id="verifyEmailEdit" @if (! $showEmailField) hidden @endif>
                    <label for="email">{{ __('frontend.auth.email') }}</label>
                    <input type="email" name="email" id="email" value="{{ $emailValue }}" required autocomplete="email">
                </div>

                <div class="oriel-verify__code">
                    <label id="verifyCodeLabel">{{ __('frontend.auth.verify_code_label') }}</label>
                    <div class="oriel-otp" role="group" aria-labelledby="verifyCodeLabel">
                        @for ($i = 0; $i < $codeLength; $i++)
                          <input
                            class="oriel-otp__box"
                            type="text"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            maxlength="1"
                            autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                            aria-label="{{ __('frontend.auth.verify_code_digit', ['number' => $i + 1]) }}"
                            data-otp-index="{{ $i }}"
                            value="{{ $oldCode[$i] ?? '' }}"
                            @if ($i === 0) autofocus @endif
                          >
                        @endfor
                    </div>
                    <input type="hidden" name="code" id="verifyCode" value="{{ $oldCode }}">
                </div>

                <button class="oriel-btn oriel-btn--solid oriel-btn--block oriel-verify__submit" type="submit">
                    {{ __('frontend.auth.verify_button') }}
                </button>
            </form>

            <p class="oriel-verify__resend">
                {{ __('frontend.auth.verify_resend_prompt') }}
                <button type="submit" form="verifyResendForm">{{ __('frontend.auth.resend_code') }}</button>
            </p>

            <form method="post" action="{{ route('frontend.auth.verify-email.resend') }}" id="verifyResendForm">
                @csrf
                <input type="hidden" name="email" id="verifyResendEmail" value="{{ $emailValue }}">
            </form>

            <div class="oriel-verify__divider"></div>
            <a class="oriel-verify__back" href="{{ route('frontend.auth.login') }}">{{ __('frontend.auth.verify_back_login') }}</a>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
(function () {
    const form = document.getElementById('verifyEmailForm');
    const boxes = Array.from(document.querySelectorAll('.oriel-otp__box'));
    const codeInput = document.getElementById('verifyCode');
    const emailInput = document.getElementById('email');
    const emailEdit = document.getElementById('verifyEmailEdit');
    const maskedEmail = document.getElementById('verifyMaskedEmail');
    const changeEmail = document.getElementById('verifyChangeEmail');
    const resendEmail = document.getElementById('verifyResendEmail');

    function digitsOnly(value) {
        return String(value || '').replace(/\D+/g, '');
    }

    function syncCode() {
        codeInput.value = boxes.map((box) => digitsOnly(box.value).slice(-1)).join('');
    }

    function fillBoxes(value) {
        const digits = digitsOnly(value).slice(0, boxes.length).split('');
        boxes.forEach((box, index) => {
            box.value = digits[index] || '';
        });
        const next = boxes[Math.min(digits.length, boxes.length - 1)];
        if (next) next.focus();
        syncCode();
    }

    function syncEmail() {
        if (resendEmail && emailInput) {
            resendEmail.value = emailInput.value;
        }
        if (maskedEmail && emailInput && emailInput.value.includes('@')) {
            const parts = emailInput.value.split('@');
            maskedEmail.textContent = parts[0].charAt(0) + '***@' + parts.slice(1).join('@');
        }
    }

    boxes.forEach((box, index) => {
        box.addEventListener('input', () => {
            const digits = digitsOnly(box.value);
            if (digits.length > 1) {
                fillBoxes(digits);
                return;
            }
            box.value = digits.slice(-1);
            if (box.value && boxes[index + 1]) {
                boxes[index + 1].focus();
            }
            syncCode();
        });

        box.addEventListener('keydown', (event) => {
            if (event.key === 'Backspace' && !box.value && boxes[index - 1]) {
                boxes[index - 1].focus();
                boxes[index - 1].value = '';
                syncCode();
            }
            if (event.key === 'ArrowLeft' && boxes[index - 1]) {
                event.preventDefault();
                boxes[index - 1].focus();
            }
            if (event.key === 'ArrowRight' && boxes[index + 1]) {
                event.preventDefault();
                boxes[index + 1].focus();
            }
        });

        box.addEventListener('paste', (event) => {
            event.preventDefault();
            fillBoxes((event.clipboardData || window.clipboardData).getData('text'));
        });
    });

    if (changeEmail && emailEdit) {
        changeEmail.addEventListener('click', () => {
            emailEdit.hidden = false;
            if (maskedEmail) maskedEmail.hidden = true;
            changeEmail.hidden = true;
            emailInput.focus();
        });
    }

    if (emailInput) {
        emailInput.addEventListener('input', syncEmail);
        syncEmail();
    }

    if (form) {
        form.addEventListener('submit', () => {
            syncCode();
            syncEmail();
        });
    }

    syncCode();
})();
</script>
@endpush
