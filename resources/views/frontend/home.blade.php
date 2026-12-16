@extends('frontend.layouts.guest')

@section('title', __('oriel.brand'))

@section('content')
@php
    $copy = $copy ?? new \App\Support\HomePageCopy($homePage ?? null, $plans ?? collect());
    $registerUrl = route('frontend.auth.register');
    $ratesUrl = route('frontend.onboarding.plans');
    $psychologistsUrl = route('frontend.services');
    $joinAsPsychologistUrl = route('frontend.join');
    $heroImage = $copy->image('hero_image', 'frontendassets/assets/img/oriel/hero-home.webp');
    $coffeeImage = $copy->image('platform_patients_image', 'frontendassets/assets/img/oriel/coffee.jpg');
    $deskImage = $copy->image('platform_pros_image', 'frontendassets/assets/img/oriel/desk.jpg');
    $homePlans = $copy->subscriptionCards();
    $faqs = $faqs ?? collect();
@endphp

<main class="oriel-home">
    <section class="oriel-hero">
        <div class="oriel-wrap oriel-hero__grid">
            <div class="oriel-hero__copy">
                <h1>
                    <span>{{ $copy->line('hero_title_1') }}</span>
                    <span>{{ $copy->line('hero_title_2') }}</span>
                </h1>
                <p>{{ $copy->line('hero_text') }}</p>
                <div class="oriel-actions">
                    <a class="oriel-btn oriel-btn--solid" href="{{ $registerUrl }}">{{ $copy->line('hero_exchange') }}</a>
                    <a class="oriel-btn oriel-btn--ghost" href="{{ $ratesUrl }}">{{ $copy->line('hero_rates') }}</a>
                </div>
            </div>
            <div class="oriel-hero__scene">
                <img src="{{ $heroImage }}" alt="" class="opacity-0">
                <span class="oriel-hero__fade" aria-hidden="true"></span>
                <div class="oriel-chat">
                    <div class="oriel-chat__bubble">
                        <p>{{ $copy->line('hero_chat_1') }}</p>
                        <time>{{ $copy->line('hero_time_1') }} <span aria-hidden="true">✓✓</span></time>
                    </div>
                    <div class="oriel-chat__row">
                        <span class="oriel-chat__avatar" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="9" r="3.2" fill="currentColor"/><path d="M6.2 18.5c.9-2.6 2.8-3.9 5.8-3.9s4.9 1.3 5.8 3.9" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </span>
                        <div class="oriel-chat__bubble">
                            <p>{{ $copy->line('hero_chat_2') }}</p>
                            <time>{{ $copy->line('hero_time_2') }}</time>
                        </div>
                    </div>
                    <div class="oriel-chat__audio">
                        <span class="oriel-chat__play" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M9 7.2v9.6l8.2-4.8L9 7.2Z" fill="currentColor"/></svg>
                        </span>
                        <span class="oriel-chat__bars" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
                        <span>{{ $copy->line('hero_audio') }}</span>
                        <time>{{ $copy->line('hero_time_3') }} <span aria-hidden="true">✓✓</span></time>
                    </div>
                </div>
            </div>
        </div>
        <div class="oriel-hero__wave-wrap">
            <svg class="oriel-hero__wave" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
                <path fill="#f6f3eb" d="M0 84C220 90 420 78 580 72C780 64 900 86 1080 76C1240 66 1340 42 1440 46V100H0Z"/>
            </svg>
        </div>
    </section>

    <section class="oriel-section" id="how-it-works">
        <div class="oriel-wrap">
            <h2>{{ $copy->line('how_title') }}</h2>
            <div class="oriel-steps">
                @foreach ([1, 2, 3] as $step)
                    <article class="oriel-step">
                        <span class="oriel-step__icon" aria-hidden="true">
                            @if ($step === 1)
                                <svg viewBox="0 0 32 32"><circle cx="16" cy="10.5" r="4" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M7.4 25c1.4-4.3 4.4-6.5 8.6-6.5s7.2 2.2 8.6 6.5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                            @elseif ($step === 2)
                                <svg viewBox="0 0 32 32"><path d="M5.2 13.2a4.6 4.6 0 0 1 4.6-4.6h5.4a4.6 4.6 0 0 1 0 9.2h-1.1L11 21.2v-3.4a4.6 4.6 0 0 1-5.8-4.6Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M15.4 8.4h6.6a4 4 0 0 1 0 8h-.8l-2.2 2.1v-2.1" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @else
                                <svg viewBox="0 0 32 32"><rect x="6.2" y="7.2" width="19.6" height="18" rx="3.2" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M6.2 12.6h19.6M11 5.2v4M21 5.2v4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M12 19.4 14.4 21.8 20.2 15.8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @endif
                        </span>
                        <div class="oriel-step__copy">
                            <h3>{{ $copy->line('how_'.$step.'_title') }}</h3>
                            <p>{{ $copy->line('how_'.$step.'_text') }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="oriel-start">
                <a class="oriel-btn oriel-btn--solid" href="{{ $registerUrl }}">{{ $copy->line('how_start') }}</a>
            </div>
        </div>
    </section>

    <section class="oriel-section oriel-section--tight">
        <div class="oriel-wrap">
            <div class="oriel-trust">
                <div class="oriel-trust__main">
                <h2>{{ $copy->line('trust_title') }}</h2>
                <div class="oriel-trust__grid">
                    <article>
                        <span aria-hidden="true"><svg viewBox="0 0 32 32"><rect x="8" y="14" width="16" height="12" rx="3" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M12 14v-2.4a4 4 0 0 1 8 0V14" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="16" cy="19.2" r="1.15" fill="currentColor"/><path d="M16 20.2v2.2" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></span>
                        <div>
                            <h3>{{ $copy->line('trust_confidential_title') }}</h3>
                            <p>{{ $copy->line('trust_confidential_text') }}</p>
                        </div>
                    </article>
                    <article>
                        <span aria-hidden="true"><svg viewBox="0 0 32 32"><circle cx="16" cy="16" r="9" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M16 11.2V16l3.4 2.2" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <div>
                            <h3>{{ $copy->line('trust_flexible_title') }}</h3>
                            <p>{{ $copy->line('trust_flexible_text') }}</p>
                        </div>
                    </article>
                    <article>
                        <span aria-hidden="true"><svg viewBox="0 0 32 32"><rect x="5.5" y="8" width="21" height="13.5" rx="1.8" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M3.8 24.5h24.4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M12.5 21.5 16 24.5l3.5-3" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                        <div>
                            <h3>{{ $copy->line('trust_remote_title') }}</h3>
                            <p>{{ $copy->line('trust_remote_text') }}</p>
                        </div>
                    </article>
                    <article>
                        <span aria-hidden="true"><svg viewBox="0 0 32 32"><circle cx="16" cy="13.2" r="6.2" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="m13.6 13.2 1.6 1.6 3.3-3.4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.2 18.2 10.4 26l5.6-2.6L21.6 26l-1.8-7.8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg></span>
                        <div>
                            <h3>{{ $copy->line('trust_verified_title') }}</h3>
                            <p>{{ $copy->line('trust_verified_text') }}</p>
                        </div>
                    </article>
                </div>
                </div>
                <aside class="oriel-price-card">
                    <h3>{{ $copy->line('trust_price_title') }}</h3>
                    <p>{{ $copy->line('trust_price_text') }}</p>
                    <div class="oriel-actions">
                        <a class="oriel-btn oriel-btn--solid" href="{{ $registerUrl }}">{{ $copy->line('hero_exchange') }}</a>
                        <a class="oriel-btn oriel-btn--ghost oriel-btn--on-mint" href="{{ $ratesUrl }}">{{ $copy->line('hero_rates') }}</a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <section class="oriel-speak">
        <div class="oriel-wrap oriel-speak__inner">
            <p class="text-white">{{ $copy->line('speak_text') }}</p>
            <a class="oriel-btn oriel-btn--light" href="{{ $registerUrl }}">{{ $copy->line('speak_button') }}</a>
        </div>
    </section>

    <section class="oriel-section oriel-platform">
        <svg class="oriel-platform__clips" width="0" height="0" aria-hidden="true">
            <defs>
                <clipPath id="orielCurveLeft" clipPathUnits="objectBoundingBox">
                    <path d="M0,0 C0.32,0.22 0.32,0.78 0,1 L1,1 L1,0 Z"/>
                </clipPath>
                <clipPath id="orielCurveRight" clipPathUnits="objectBoundingBox">
                    <path d="M1,0 C0.68,0.22 0.68,0.78 1,1 L0,1 L0,0 Z"/>
                </clipPath>
            </defs>
        </svg>
        <div class="oriel-wrap">
            <p class="oriel-kicker">{{ $copy->line('platform_kicker') }} <span></span></p>
            <h2 class="oriel-platform__title">
                {{ $copy->line('platform_title') }}
                
            </h2>
            <div class="oriel-platform__grid">
                <article class="oriel-platform__card oriel-platform__card--photo">
                    <img src="{{ $coffeeImage }}" alt="">
                    <div>
                        <span class="oriel-platform__badge oriel-platform__badge--person" aria-hidden="true">
                            <svg viewBox="0 0 32 32"><circle cx="15" cy="11.5" r="4" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M7.4 24.2c1.2-3.8 4-5.6 7.6-5.6 1.1 0 2.1.15 3 .5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M22.6 16.6c.55-.7 1.45-.85 2.05-.2.5.55.45 1.35-.15 2.05L22.4 20.8l-2.1-2.35c-.6-.7-.65-1.5-.15-2.05.6-.65 1.5-.5 2.05.2Z" fill="currentColor"/></svg>
                        </span>
                        <h3>{{ $copy->line('platform_patients_title') }}</h3>
                        <p>{{ $copy->line('platform_patients_text') }}</p>
                        <a class="oriel-btn oriel-btn--solid" href="{{ $joinAsPsychologistUrl }}">{{ $copy->line('platform_patients_button') }} <span aria-hidden="true">→</span></a>
                    </div>
                </article>
                <article class="oriel-platform__card oriel-platform__card--mint">
                    <div>
                        <span class="oriel-platform__badge oriel-platform__badge--cap" aria-hidden="true">
                            <svg viewBox="0 0 32 32"><path d="M3.5 14 16 8l12.5 6L16 20 3.5 14Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M9.5 16.6v5c0 1.3 2.8 3 6.5 3s6.5-1.7 6.5-3v-5" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M28.5 14v7.2" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </span>
                        <h3>{{ $copy->line('platform_pros_title') }}</h3>
                        <p>{{ $copy->line('platform_pros_text') }}</p>
                        <a class="oriel-btn oriel-btn--ghost oriel-btn--on-mint" href="{{ $joinAsPsychologistUrl }}">{{ $copy->line('platform_pros_button') }} <span aria-hidden="true">→</span></a>
                    </div>
                    <img src="{{ $deskImage }}" alt="">
                </article>
            </div>
        </div>
    </section>

    <section class="oriel-section oriel-pricing" id="rates">
        <div class="oriel-wrap">
            <header class="oriel-pricing__head">
                <h2>{{ $copy->line('pricing_title') }}</h2>
                <p>{{ $copy->line('pricing_text') }}</p>
            </header>

            <article class="oriel-once">
                <div>
                    <p class="oriel-kicker">{{ $copy->line('pricing_once_kicker') }}</p>
                    <h3>{{ $copy->line('pricing_once_title') }}</h3>
                    <p>{{ $copy->line('pricing_once_text') }}</p>
                </div>
                <div>
                    <strong>{{ $copy->line('pricing_once_count') }}</strong>
                    <span>{{ $copy->line('pricing_once_delay') }}</span>
                    <span>{{ $copy->line('pricing_once_mode') }}</span>
                </div>
                <div class="oriel-once__buy">
                    <p><b>{{ $copy->oncePrice() }}</b> <small>{{ $copy->line('pricing_once_unit') }}</small></p>
                    <a class="oriel-btn oriel-btn--ghost" href="{{ $registerUrl }}">{{ $copy->line('pricing_once_button') }}</a>
                </div>
            </article>

            <div class="oriel-pricing__subhead">
                <h3>{{ $copy->line('pricing_monthly_title') }}</h3>
                <span>{{ $copy->line('pricing_monthly_note') }}</span>
            </div>

            <div class="oriel-plans">
                @foreach ($homePlans as $plan)
                    <article class="oriel-plan oriel-plan--{{ $plan['key'] }}">
                        <div class="oriel-plan__top">
                            <h3>{{ $plan['name'] }}</h3>
                            <p>{{ $plan['text'] }}</p>
                            <p class="oriel-plan__count"><b>{{ $plan['count'] }}</b> <span>{{ $copy->line('pricing_per_month') }}</span></p>
                            <div class="oriel-plan__meter" aria-hidden="true">
                                @for ($i = 0; $i < (int) $plan['count']; $i++)
                                    <i></i>
                                @endfor
                            </div>
                        </div>
                        <div class="oriel-plan__body">
                        <dl>
                            <div>
                                <dt>{{ $copy->line('pricing_delay_label') }}</dt>
                                <dd>{{ $plan['delay'] }}@if ($plan['delay_sub'])<small>{{ $plan['delay_sub'] }}</small>@endif</dd>
                            </div>
                            <div>
                                <dt>{{ $copy->line('pricing_modes_label') }}</dt>
                                <dd>{{ $plan['modes'] }}@if ($plan['modes_sub'])<small>{{ $plan['modes_sub'] }}</small>@endif</dd>
                            </div>
                        </dl>
                        <p class="oriel-plan__price"><b>{{ $plan['price'] }}</b> <small>{{ $copy->line('pricing_per_month_price') }}</small></p>
                        <a class="oriel-btn oriel-btn--solid oriel-btn--block" href="{{ $registerUrl }}">{{ __('oriel.pricing.choose', ['name' => $plan['name']]) }}</a>
                        </div>
                    </article>
                @endforeach
            </div>
            <p class="oriel-pricing__note">{{ $copy->line('pricing_fair_use') }}</p>

            <article class="oriel-extra">
                <div>
                    <h3>{{ $copy->line('pricing_extra_title') }}</h3>
                    <p>{{ $copy->line('pricing_extra_text') }}</p>
                </div>
                <p><b>{{ $copy->extraPrice() }}</b> <small>{{ $copy->line('pricing_extra_unit') }}</small></p>
            </article>
        </div>
    </section>

    <section class="oriel-section oriel-faq">
        <div class="oriel-wrap oriel-faq__panel">
            <header>
                <h2>{{ $copy->line('faq_title') }}</h2>
                <p>{{ $copy->line('faq_text') }}</p>
            </header>
            <div class="oriel-faq__list">
                @forelse ($faqs as $item)
                    @if ($item->question)
                        <details name="oriel-faq" @if ($loop->first) open @endif>
                            <summary>{{ $item->question }}</summary>
                            <p>{{ $item->answer }}</p>
                        </details>
                    @endif
                @empty
                    @foreach (__('oriel.faq.items') as $item)
                        <details name="oriel-faq" @if ($loop->first) open @endif>
                            <summary>{{ $item['q'] }}</summary>
                            <p>{{ $item['a'] }}</p>
                        </details>
                    @endforeach
                @endforelse
            </div>
            <div class="oriel-start">
                <a class="oriel-btn oriel-btn--ghost" href="{{ route('frontend.faq') }}">{{ $copy->line('faq_more') }}</a>
            </div>
        </div>
    </section>
</main>
@endsection
