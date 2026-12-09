@extends('frontend.layouts.guest')

@section('title', __('oriel.brand'))

@section('content')
@php
    $registerUrl = route('frontend.auth.register');
    $ratesUrl = route('frontend.onboarding.plans');
    $psychologistsUrl = route('frontend.services');
    $joinUrl = route('frontend.auth.register', ['role' => 'psychologist']);
    $heroImage = asset('frontendassets/assets/img/oriel/hero.jpg').'?v='.(is_file(public_path('frontendassets/assets/img/oriel/hero.jpg')) ? filemtime(public_path('frontendassets/assets/img/oriel/hero.jpg')) : 1);
    $coffeeImage = asset('frontendassets/assets/img/oriel/coffee.jpg');
    $deskImage = asset('frontendassets/assets/img/oriel/desk.jpg');
@endphp

<main class="oriel-home">
    <section class="oriel-hero">
        <div class="oriel-wrap oriel-hero__grid">
            <div class="oriel-hero__copy">
                <h1>
                    <span>{{ __('oriel.hero.title_1') }}</span>
                    <span>{{ __('oriel.hero.title_2') }}</span>
                </h1>
                <p>{{ __('oriel.hero.text') }}</p>
                <div class="oriel-actions">
                    <a class="oriel-btn oriel-btn--solid" href="{{ $registerUrl }}">{{ __('oriel.hero.exchange') }}</a>
                    <a class="oriel-btn oriel-btn--ghost" href="{{ $ratesUrl }}">{{ __('oriel.hero.rates') }}</a>
                </div>
            </div>
            <div class="oriel-hero__scene">
                <img src="{{ $heroImage }}" alt="">
                <span class="oriel-hero__fade" aria-hidden="true"></span>
                <div class="oriel-chat">
                    <div class="oriel-chat__bubble">
                        <p>{{ __('oriel.hero.chat_1') }}</p>
                        <time>{{ __('oriel.hero.time_1') }} <span aria-hidden="true">✓✓</span></time>
                    </div>
                    <div class="oriel-chat__row">
                        <span class="oriel-chat__avatar" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="9" r="3.2" fill="currentColor"/><path d="M6.2 18.5c.9-2.6 2.8-3.9 5.8-3.9s4.9 1.3 5.8 3.9" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </span>
                        <div class="oriel-chat__bubble">
                            <p>{{ __('oriel.hero.chat_2') }}</p>
                            <time>{{ __('oriel.hero.time_2') }}</time>
                        </div>
                    </div>
                    <div class="oriel-chat__audio">
                        <span class="oriel-chat__play" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M9 7.2v9.6l8.2-4.8L9 7.2Z" fill="currentColor"/></svg>
                        </span>
                        <span class="oriel-chat__bars" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
                        <span>{{ __('oriel.hero.audio') }}</span>
                        <time>{{ __('oriel.hero.time_3') }} <span aria-hidden="true">✓✓</span></time>
                    </div>
                </div>
            </div>
        </div>
        <div class="oriel-wrap oriel-hero__wave-wrap">
            <svg class="oriel-hero__wave" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#f6f3eb" d="M0 84C220 90 420 78 580 72C780 64 900 86 1080 76C1240 66 1340 42 1440 46V100H0Z"/>
            </svg>
        </div>
    </section>

    <section class="oriel-section" id="how-it-works">
        <div class="oriel-wrap">
            <h2>{{ __('oriel.how.title') }}</h2>
            <div class="oriel-steps">
                @foreach ([1, 2, 3] as $step)
                    <article class="oriel-step">
                        <span class="oriel-step__icon" aria-hidden="true">
                            @if ($step === 1)
                                <svg viewBox="0 0 32 32"><circle cx="16" cy="11" r="4.2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M7.5 25.5c1.4-4.2 4.4-6.3 8.5-6.3s7.1 2.1 8.5 6.3" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            @elseif ($step === 2)
                                <svg viewBox="0 0 32 32"><path d="M7 8.5h12.5a4 4 0 0 1 0 8H13l-4.2 3.4V16.2A4.2 4.2 0 0 1 7 8.5Z" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M14 14.5h9.2a3.4 3.4 0 0 1 0 6.8H19l-3.2 2.6v-2.4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            @else
                                <svg viewBox="0 0 32 32"><rect x="6.5" y="8" width="19" height="16.5" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M6.5 13h19M11 6.5V9M21 6.5V9" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            @endif
                        </span>
                        <h3>{{ __('oriel.how.'.$step.'_title') }}</h3>
                        <p>{{ __('oriel.how.'.$step.'_text') }}</p>
                    </article>
                @endforeach
            </div>
            <div class="oriel-start">
                <a class="oriel-btn oriel-btn--solid" href="{{ $ratesUrl }}">{{ __('oriel.how.start_today') }}</a>
            </div>
        </div>
    </section>

    <section class="oriel-section oriel-section--tight">
        <div class="oriel-wrap">
            <h2>{{ __('oriel.trust.title') }}</h2>
            <div class="oriel-trust">
                <div class="oriel-trust__grid">
                    <article>
                        <span aria-hidden="true"><svg viewBox="0 0 32 32"><rect x="8" y="14" width="16" height="11" rx="2.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 14v-2.2a4 4 0 0 1 8 0V14" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>{{ __('oriel.trust.confidential_title') }}</h3>
                        <p>{{ __('oriel.trust.confidential_text') }}</p>
                    </article>
                    <article>
                        <span aria-hidden="true"><svg viewBox="0 0 32 32"><circle cx="16" cy="16" r="8.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M16 11.5V16l3 2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>{{ __('oriel.trust.flexible_title') }}</h3>
                        <p>{{ __('oriel.trust.flexible_text') }}</p>
                    </article>
                    <article>
                        <span aria-hidden="true"><svg viewBox="0 0 32 32"><rect x="6" y="9" width="20" height="13" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M12 25h8" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg></span>
                        <h3>{{ __('oriel.trust.remote_title') }}</h3>
                        <p>{{ __('oriel.trust.remote_text') }}</p>
                    </article>
                    <article>
                        <span class="oriel-trust__verified" aria-hidden="true">
                            <svg viewBox="0 0 32 32"><circle cx="16" cy="16" r="16" fill="#16382f"/><circle cx="15" cy="13" r="3.2" fill="#fff"/><path d="M9.2 23.2c1-3.1 3.2-4.6 5.8-4.6 2.7 0 4.9 1.5 5.9 4.6" fill="none" stroke="#fff" stroke-width="1.6" stroke-linecap="round"/><circle cx="23.2" cy="21.2" r="4.2" fill="#1b6b56"/><path d="m21.4 21.2 1.2 1.2 2.3-2.4" fill="none" stroke="#fff" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h3>{{ __('oriel.trust.verified_title') }}</h3>
                        <p>{{ __('oriel.trust.verified_text') }}</p>
                    </article>
                </div>
                <aside class="oriel-price-card">
                    <h3>{{ __('oriel.trust.price_title') }}</h3>
                    <p>{{ __('oriel.trust.price_text') }}</p>
                    <div class="oriel-actions">
                        <a class="oriel-btn oriel-btn--solid" href="{{ $registerUrl }}">{{ __('oriel.hero.exchange') }}</a>
                        <a class="oriel-btn oriel-btn--ghost oriel-btn--on-mint" href="{{ $ratesUrl }}">{{ __('oriel.hero.rates') }}</a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <section class="oriel-speak">
        <div class="oriel-wrap oriel-speak__inner">
            <p>{{ __('oriel.speak.text') }}</p>
            <a class="oriel-btn oriel-btn--light" href="{{ $registerUrl }}">{{ __('oriel.speak.button') }}</a>
        </div>
    </section>

    <section class="oriel-section oriel-platform">
        <div class="oriel-wrap">
            <p class="oriel-kicker">{{ __('oriel.platform.kicker') }} <span></span></p>
            <h2 class="oriel-platform__title">{{ __('oriel.platform.title') }}</h2>
            <div class="oriel-platform__grid">
                <article class="oriel-platform__card oriel-platform__card--photo">
                    <img src="{{ $coffeeImage }}" alt="">
                    <div>
                        <span class="oriel-platform__badge" aria-hidden="true">
                            <svg viewBox="0 0 32 32"><circle cx="16" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M8 25c1.3-4 4.2-6 8-6s6.7 2 8 6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                        </span>
                        <h3>{{ __('oriel.platform.patients_title') }}</h3>
                        <p>{{ __('oriel.platform.patients_text') }}</p>
                        <a class="oriel-btn oriel-btn--solid" href="{{ $psychologistsUrl }}">{{ __('oriel.platform.patients_button') }} <span aria-hidden="true">→</span></a>
                    </div>
                </article>
                <article class="oriel-platform__card oriel-platform__card--mint">
                    <div>
                        <span class="oriel-platform__badge" aria-hidden="true">
                            <svg viewBox="0 0 32 32"><path d="M16 7.5 5.5 13 16 18.5 26.5 13 16 7.5Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M11.5 15.2v4.4c0 1.8 2 3.4 4.5 3.4s4.5-1.6 4.5-3.4v-4.4" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M26.5 13v7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                        </span>
                        <h3>{{ __('oriel.platform.pros_title') }}</h3>
                        <p>{{ __('oriel.platform.pros_text') }}</p>
                        <a class="oriel-btn oriel-btn--ghost oriel-btn--on-mint" href="{{ $joinUrl }}">{{ __('oriel.platform.pros_button') }} <span aria-hidden="true">→</span></a>
                    </div>
                    <img src="{{ $deskImage }}" alt="">
                </article>
            </div>
        </div>
    </section>

    <section class="oriel-section oriel-pricing" id="rates">
        <div class="oriel-wrap">
            <header class="oriel-pricing__head">
                <h2>{{ __('oriel.pricing.title') }}</h2>
                <p>{{ __('oriel.pricing.text') }}</p>
            </header>

            <article class="oriel-once">
                <div>
                    <p class="oriel-kicker">{{ __('oriel.pricing.once_kicker') }}</p>
                    <h3>{{ __('oriel.pricing.once_title') }}</h3>
                    <p>{{ __('oriel.pricing.once_text') }}</p>
                </div>
                <div>
                    <strong>{{ __('oriel.pricing.once_count') }}</strong>
                    <span>{{ __('oriel.pricing.once_delay') }}</span>
                    <span>{{ __('oriel.pricing.once_mode') }}</span>
                </div>
                <div class="oriel-once__buy">
                    <p><b>{{ __('oriel.pricing.once_price') }}</b> <small>{{ __('oriel.pricing.once_unit') }}</small></p>
                    <a class="oriel-btn oriel-btn--ghost" href="{{ $registerUrl }}">{{ __('oriel.pricing.once_button') }}</a>
                </div>
            </article>

            <div class="oriel-pricing__subhead">
                <h3>{{ __('oriel.pricing.monthly_title') }}</h3>
                <span>{{ __('oriel.pricing.monthly_note') }}</span>
            </div>

            <div class="oriel-plans">
                @foreach (__('oriel.pricing.plans') as $key => $plan)
                    <article class="oriel-plan oriel-plan--{{ $key }}">
                        <div class="oriel-plan__top">
                            <h3>{{ $plan['name'] }}</h3>
                            <p>{{ $plan['text'] }}</p>
                            <p class="oriel-plan__count"><b>{{ $plan['count'] }}</b> <span>{{ __('oriel.pricing.per_month') }}</span></p>
                            <div class="oriel-plan__meter" aria-hidden="true">
                                @for ($i = 0; $i < (int) $plan['count']; $i++)
                                    <i></i>
                                @endfor
                            </div>
                        </div>
                        <div class="oriel-plan__body">
                        <dl>
                            <div>
                                <dt>{{ __('oriel.pricing.delay_label') }}</dt>
                                <dd>{{ $plan['delay'] }}@if ($plan['delay_sub'])<small>{{ $plan['delay_sub'] }}</small>@endif</dd>
                            </div>
                            <div>
                                <dt>{{ __('oriel.pricing.modes_label') }}</dt>
                                <dd>{{ $plan['modes'] }}@if ($plan['modes_sub'])<small>{{ $plan['modes_sub'] }}</small>@endif</dd>
                            </div>
                        </dl>
                        <p class="oriel-plan__price"><b>{{ $plan['price'] }}</b> <small>{{ __('oriel.pricing.per_month_price') }}</small></p>
                        <a class="oriel-btn oriel-btn--solid oriel-btn--block" href="{{ $registerUrl }}">{{ __('oriel.pricing.choose', ['name' => $plan['name']]) }}</a>
                        </div>
                    </article>
                @endforeach
            </div>
            <p class="oriel-pricing__note">{{ __('oriel.pricing.fair_use') }}</p>

            <article class="oriel-extra">
                <div>
                    <h3>{{ __('oriel.pricing.extra_title') }}</h3>
                    <p>{{ __('oriel.pricing.extra_text') }}</p>
                </div>
                <p><b>{{ __('oriel.pricing.extra_price') }}</b> <small>{{ __('oriel.pricing.extra_unit') }}</small></p>
            </article>
        </div>
    </section>

    <section class="oriel-section oriel-faq">
        <div class="oriel-wrap oriel-faq__panel">
            <header>
                <h2>{{ __('oriel.faq.title') }}</h2>
                <p>{{ __('oriel.faq.text') }}</p>
            </header>
            <div class="oriel-faq__list">
                @foreach (__('oriel.faq.items') as $item)
                    <details open>
                        <summary>{{ $item['q'] }}</summary>
                        <p>{{ $item['a'] }}</p>
                    </details>
                @endforeach
            </div>
            <div class="oriel-start">
                <a class="oriel-btn oriel-btn--ghost" href="{{ route('frontend.faq') }}">{{ __('oriel.faq.more') }}</a>
            </div>
        </div>
    </section>
</main>
@endsection
