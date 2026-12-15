@php
  $site = app(\App\Services\Cms\CmsSiteSettingService::class)->current();
@endphp
@extends('frontend.layouts.guest')

@section('title', $site->loginCopy('login_form_title', __('frontend.auth.login_title')))

@section('content')
<main class="oriel-home oriel-login">
    <section class="oriel-section">
        <div class="oriel-wrap oriel-login__grid">
            <aside class="oriel-login__aside">
                <p class="oriel-join__kicker">{{ \App\Support\ChromeCopy::current()->line('nav_login', 'oriel.nav.login') }}</p>
                <h1>{{ $site->loginCopy('login_visual_title', __('frontend.auth.brand_title')) }}</h1>
                <p>{{ $site->loginCopy('login_visual_text', __('frontend.auth.brand_text')) }}</p>
                <ul class="oriel-login__points">
                    <li>{{ $site->loginCopy('login_point_1', __('frontend.auth.brand_point_1')) }}</li>
                    <li>{{ $site->loginCopy('login_point_2', __('frontend.auth.brand_point_2')) }}</li>
                    <li>{{ $site->loginCopy('login_point_3', __('frontend.auth.brand_point_3')) }}</li>
                    @if ($site->loginCopy('login_point_4'))
                        <li>{{ $site->loginCopy('login_point_4') }}</li>
                    @endif
                </ul>
            </aside>

            <div class="oriel-login__card">
                <h2>{{ $site->loginCopy('login_form_title', __('frontend.auth.login_title')) }}</h2>
                <p>{{ $site->loginCopy('login_form_subtitle', __('frontend.auth.login_subtitle')) }}</p>

                @if (session('success'))
                    <div class="oriel-login__success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="oriel-rates__notice">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="post" action="{{ route('frontend.auth.login') }}">
                    @csrf
                    <div class="form-group" data-icon="mail">
                        <label for="email">{{ __('frontend.auth.email') }}</label>
                        <input type="email" name="email" id="email" value="{{ old('email', request('email')) }}" required autofocus>
                    </div>
                    <div class="form-group oriel-pass" data-icon="lock">
                        <label for="password">{{ __('frontend.auth.password') }}</label>
                        <input type="password" name="password" id="password" required>
                        <button type="button" class="oriel-eye" aria-label="{{ __('oriel.psych_reg.show_password') }}"></button>
                    </div>
                    <div class="oriel-login__row">
                        <label class="oriel-login__check">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                            {{ __('frontend.auth.remember') }}
                        </label>
                        <a href="{{ route('frontend.auth.password.request') }}">{{ __('frontend.auth.forgot_password') }}</a>
                    </div>
                    <button class="oriel-btn oriel-btn--solid oriel-btn--block" type="submit">
                        {{ __('frontend.auth.login_button') }}
                        <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </form>
                <p class="oriel-login__foot">
                    {{ __('frontend.auth.no_account') }}
                    <a href="{{ route('frontend.auth.register') }}">{{ __('frontend.nav.register') }}</a>
                </p>
            </div>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.oriel-login .oriel-eye').forEach((button) => {
    button.addEventListener('click', () => {
        const input = button.parentElement.querySelector('input');
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.classList.toggle('is-on', show);
    });
});
</script>
@endpush
