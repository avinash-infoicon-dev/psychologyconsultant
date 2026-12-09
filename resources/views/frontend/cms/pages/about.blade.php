@php
    $registerUrl = route('frontend.auth.register');
    $ratesUrl = route('frontend.onboarding.plans');
    $scene = \App\Support\PublicMedia::versionedAssetHref('frontendassets/assets/img/oriel/hero.jpg');
    $writeImage = \App\Support\PublicMedia::versionedAssetHref('frontendassets/assets/img/oriel/guide-write.jpg');
    $voiceImage = \App\Support\PublicMedia::versionedAssetHref('frontendassets/assets/img/oriel/guide-voice.jpg');
    $steps = __('oriel.guide.steps');
    $benefits = __('oriel.guide.benefits');
@endphp

<main class="oriel-home oriel-guide">
    <section class="oriel-guide__hero">
        <img class="oriel-guide__scene" src="{{ $scene }}" alt="">
        <div class="oriel-wrap oriel-guide__hero-grid">
            <div class="oriel-guide__copy">
                <h1>{{ __('oriel.guide.title') }}</h1>
                <p class="oriel-guide__lead">{{ __('oriel.guide.lead') }}</p>
                <p>{{ __('oriel.guide.text') }}</p>
                <div class="oriel-actions">
                    <a class="oriel-btn oriel-btn--solid" href="{{ $registerUrl }}">
                        {{ __('oriel.guide.exchange') }}
                        <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a class="oriel-btn oriel-btn--ghost" href="{{ $ratesUrl }}">{{ __('oriel.guide.rates') }}</a>
                </div>
            </div>
            <div class="oriel-phone" aria-hidden="true">
                <div class="oriel-phone__bubble">
                    <span class="oriel-phone__avatar">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="9" r="3.2" fill="currentColor"/><path d="M6.2 18.5c.9-2.6 2.8-3.9 5.8-3.9s4.9 1.3 5.8 3.9" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    </span>
                    <div>
                        <p>{{ __('oriel.guide.chat_1') }}</p>
                        <time>{{ __('oriel.guide.time_1') }} <span>✓✓</span></time>
                    </div>
                </div>
                <div class="oriel-phone__bubble oriel-phone__bubble--reply">
                    <span class="oriel-phone__avatar oriel-phone__avatar--green">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="9" r="3.2" fill="currentColor"/><path d="M6.2 18.5c.9-2.6 2.8-3.9 5.8-3.9s4.9 1.3 5.8 3.9" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    </span>
                    <div>
                        <p>{{ __('oriel.guide.chat_2') }}</p>
                        <time>{{ __('oriel.guide.time_2') }}</time>
                    </div>
                </div>
                <div class="oriel-phone__audio">
                    <span class="oriel-phone__play">
                        <svg viewBox="0 0 24 24"><path d="M9 7.2v9.6l8.2-4.8L9 7.2Z" fill="currentColor"/></svg>
                    </span>
                    <span class="oriel-phone__bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
                    <span>{{ __('oriel.guide.audio') }}</span>
                </div>
            </div>
        </div>
        <svg class="oriel-guide__wave" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#f6f3eb" d="M0 70C240 96 480 28 760 48C1040 68 1220 20 1440 40V100H0Z"/>
        </svg>
    </section>

    <section class="oriel-section oriel-guide__steps-wrap">
        <div class="oriel-wrap">
            <h2 class="oriel-guide__center">
                {{ __('oriel.guide.steps_title') }}
                <svg viewBox="0 0 28 28" aria-hidden="true"><path d="M14 2.5l1.4 6.2 6.2 1.4-6.2 1.4L14 17.7l-1.4-6.2-6.2-1.4 6.2-1.4L14 2.5Z" fill="currentColor"/><path d="M22 15l.7 2.6 2.6.7-2.6.7-.7 2.6-.7-2.6-2.6-.7 2.6-.7.7-2.6Z" fill="currentColor"/></svg>
            </h2>
            <div class="oriel-guide__steps">
                @foreach ($steps as $index => $step)
                    @if ($index > 0)
                        <span class="oriel-guide__next" aria-hidden="true">
                            <svg viewBox="0 0 16 16"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                    @endif
                    <article class="oriel-guide__step">
                        <span class="oriel-guide__icon">
                            @if ($index === 0)
                                <svg viewBox="0 0 32 32"><circle cx="13" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M5.5 25c1.2-3.8 3.8-5.6 7.5-5.6s6.3 1.8 7.5 5.6M23 11v6M20 14h6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            @elseif ($index === 1)
                                <svg viewBox="0 0 32 32"><circle cx="11" cy="12" r="3.4" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="21" cy="12.5" r="2.8" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M4.8 24.5c1-3.2 3.2-4.8 6.2-4.8s5.2 1.6 6.2 4.8M16.5 24.2c.7-2.2 2.2-3.4 4.4-3.4 2.1 0 3.6 1.1 4.3 3.2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            @elseif ($index === 2)
                                <svg viewBox="0 0 32 32"><path d="M7 8.5h12.5a4 4 0 0 1 0 8H13l-4.2 3.4V16.2A4.2 4.2 0 0 1 7 8.5Z" fill="none" stroke="currentColor" stroke-width="1.7"/></svg>
                            @else
                                <svg viewBox="0 0 32 32"><rect x="6.5" y="8" width="19" height="16.5" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M6.5 13h19M11 6.5V9M21 6.5V9" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            @endif
                            <b>{{ $index + 1 }}</b>
                        </span>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="oriel-section oriel-section--tight">
        <div class="oriel-wrap">
            <h2 class="oriel-guide__center">{{ __('oriel.guide.ways_title') }}</h2>
            <div class="oriel-guide__ways">
                <article class="oriel-guide__way">
                    <img src="{{ $writeImage }}" alt="">
                    <div>
                        <span class="oriel-guide__mini" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M5 6.5h10a3 3 0 0 1 0 6H9.5L6.5 15V12.2A3.2 3.2 0 0 1 5 6.5Z" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
                        </span>
                        <div>
                            <h3>{{ __('oriel.guide.write_title') }}</h3>
                            <p>{{ __('oriel.guide.write_text') }}</p>
                        </div>
                    </div>
                </article>
                <article class="oriel-guide__way">
                    <img src="{{ $voiceImage }}" alt="">
                    <div>
                        <span class="oriel-guide__mini" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><rect x="9" y="4" width="6" height="10" rx="3" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M7 11.5a5 5 0 0 0 10 0M12 16.5V20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </span>
                        <div>
                            <h3>{{ __('oriel.guide.voice_title') }}</h3>
                            <p>{{ __('oriel.guide.voice_text') }}</p>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="oriel-section oriel-section--tight">
        <div class="oriel-wrap oriel-guide__offer">
            <article class="oriel-guide__start">
                <h2>{{ __('oriel.guide.offer_title') }}</h2>
                <p class="oriel-guide__price"><b>{{ __('oriel.guide.offer_price') }}</b> <small>{{ __('oriel.guide.offer_unit') }}</small></p>
                <ul>
                    @foreach (__('oriel.guide.offer_points') as $point)
                        <li>
                            <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8.2 6.2 11.5 13 4.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>
                <div class="oriel-actions">
                    <a class="oriel-btn oriel-btn--solid" href="{{ $registerUrl }}">
                        {{ __('oriel.guide.exchange') }}
                        <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a class="oriel-btn oriel-btn--ghost oriel-btn--on-mint" href="{{ $ratesUrl }}">{{ __('oriel.guide.plans') }}</a>
                </div>
                <svg class="oriel-guide__leaf" viewBox="0 0 120 140" aria-hidden="true">
                    <path d="M96 18c-28 6-48 28-58 52 18-8 34-6 48 4-8 16-24 28-46 34 8 10 22 16 38 16 28 0 48-24 52-58 2-18-8-40-34-48Z" fill="#b7d7c4"/>
                    <path d="M38 122c18-28 28-52 34-84" fill="none" stroke="#7eae93" stroke-width="3" stroke-linecap="round"/>
                </svg>
            </article>
            <article class="oriel-guide__benefits">
                @foreach ($benefits as $index => $benefit)
                    <div>
                        <span aria-hidden="true">
                            @if ($index === 0)
                                <svg viewBox="0 0 32 32"><rect x="6.5" y="8" width="19" height="16.5" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M6.5 13h19M11 6.5V9M21 6.5V9" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            @elseif ($index === 1)
                                <svg viewBox="0 0 32 32"><path d="M16 27s-8-6.2-8-12.2A5.2 5.2 0 0 1 16 11a5.2 5.2 0 0 1 8 3.8C24 20.8 16 27 16 27Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="16" cy="15.2" r="1.8" fill="currentColor"/></svg>
                            @elseif ($index === 2)
                                <svg viewBox="0 0 32 32"><circle cx="16" cy="11" r="4" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M7.5 25.5c1.4-4.2 4.4-6.3 8.5-6.3s7.1 2.1 8.5 6.3" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            @else
                                <svg viewBox="0 0 32 32"><circle cx="16" cy="16" r="8.5" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M16 11.5V16l3 2" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            @endif
                        </span>
                        <div>
                            <h3>{{ $benefit['title'] }}</h3>
                            <p>{{ $benefit['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </article>
        </div>
    </section>

    <section class="oriel-section oriel-section--tight">
        <div class="oriel-wrap">
            <div class="oriel-guide__cta">
                <h2>{{ __('oriel.guide.cta_title') }}</h2>
                <p>{{ __('oriel.guide.cta_text') }}</p>
                <a class="oriel-btn oriel-btn--light" href="{{ $registerUrl }}">
                    {{ __('oriel.guide.exchange') }}
                    <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>
            <p class="oriel-guide__disclaimer">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.5 21 20H3L12 3.5Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M12 9.5v5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="12" cy="17.2" r="0.8" fill="currentColor"/></svg>
                {{ __('oriel.guide.disclaimer') }}
            </p>
        </div>
    </section>
</main>
