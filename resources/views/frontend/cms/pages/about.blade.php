@php
    $copy = new \App\Support\AboutPageCopy($page ?? null);
    $registerUrl = route('frontend.auth.register');
    $ratesUrl = route('frontend.onboarding.plans');
    $scene = $copy->image('guide_scene', 'frontendassets/assets/img/oriel/hero.jpg');
    $writeImage = $copy->image('guide_write_image', 'frontendassets/assets/img/oriel/guide-write.webp');
    $voiceImage = $copy->image('guide_voice_image', 'frontendassets/assets/img/oriel/guide-voice.webp');
    $steps = $copy->steps();
    $benefits = $copy->benefits();
@endphp

<main class="oriel-home oriel-guide">
    <section class="oriel-guide__hero">
        <img class="oriel-guide__scene" src="{{ $scene }}" alt="">
        <div class="oriel-wrap oriel-guide__hero-grid">
            <div class="oriel-guide__copy">
                <h1>{{ $copy->line('guide_title') }}</h1>
                <p class="oriel-guide__lead">{{ $copy->line('guide_lead') }}</p>
                <p>{{ $copy->line('guide_text') }}</p>
                <div class="oriel-actions">
                    <a class="oriel-btn oriel-btn--solid" href="{{ $registerUrl }}">
                        {{ $copy->line('guide_exchange') }}
                        <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a class="oriel-btn oriel-btn--ghost" href="{{ $ratesUrl }}">{{ $copy->line('guide_rates') }}</a>
                </div>
            </div>
            <div class="oriel-phone" aria-hidden="true">
                <div class="oriel-phone__bubble">
                    <span class="oriel-phone__avatar">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="9" r="3.2" fill="currentColor"/><path d="M6.2 18.5c.9-2.6 2.8-3.9 5.8-3.9s4.9 1.3 5.8 3.9" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                    </span>
                    <div>
                        <p>{{ $copy->line('guide_chat_1') }}</p>
                        <time>{{ $copy->line('guide_time_1') }} <span>✓✓</span></time>
                    </div>
                </div>
                <div class="oriel-phone__bubble oriel-phone__bubble--reply">
                    <span class="oriel-phone__avatar oriel-phone__avatar--green">
                        <svg viewBox="0 0 24 24"><path d="M8 14.5a3.2 3.2 0 0 1 3.2-3.2h.2a3.2 3.2 0 0 1 3.2 3.2V15a2.2 2.2 0 0 1-2.2 2.2h-2.2A2.2 2.2 0 0 1 8 15v-.5Z" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="M10.2 12.2V11a1.8 1.8 0 0 1 3.6 0v1.2" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    </span>
                    <div>
                        <p>{{ $copy->line('guide_chat_2') }}</p>
                        <time>{{ $copy->line('guide_time_2') }}</time>
                    </div>
                </div>
                <div class="oriel-phone__audio">
                    <span class="oriel-phone__play">
                        <svg viewBox="0 0 24 24"><path d="M9 7.2v9.6l8.2-4.8L9 7.2Z" fill="currentColor"/></svg>
                    </span>
                    <span class="oriel-phone__bars"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
                    <span>{{ $copy->line('guide_audio') }}</span>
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
                {{ $copy->line('guide_steps_title') }}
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
                                <svg viewBox="0 0 32 32"><circle cx="13" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M6 24.5c1.1-3.6 3.5-5.4 7-5.4s5.9 1.8 7 5.4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M23 10.5v6M20 13.5h6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                            @elseif ($index === 1)
                                <svg viewBox="0 0 32 32"><circle cx="12" cy="12" r="3.6" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="21" cy="13" r="2.8" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M5.5 24.5c1-3.2 3.2-4.8 6.5-4.8s5.5 1.6 6.5 4.8M17 24.2c.6-2.1 2.1-3.2 4.2-3.2 2 0 3.4 1 4.1 3" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                            @elseif ($index === 2)
                                <svg viewBox="0 0 32 32"><path d="M7 9.5h11.5a3.8 3.8 0 0 1 0 7.6H12.2L8 20.2v-3.2A3.8 3.8 0 0 1 7 9.5Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
                            @else
                                <svg viewBox="0 0 32 32"><rect x="6.5" y="8" width="19" height="16" rx="3" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M6.5 13h19M11 6.2V9.2M21 6.2V9.2" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="m13 19.2 2.1 2.1 4.2-4.4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @endif
                            <b>{{ $index + 1 }}</b>
                        </span>
                        <div>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['text'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="oriel-section oriel-section--tight">
        <div class="oriel-wrap">
            <h2 class="oriel-guide__center">{{ $copy->line('guide_ways_title') }}</h2>
            <div class="oriel-guide__ways">
                <article class="oriel-guide__way">
                    <img src="{{ $writeImage }}" alt="">
                    <div>
                        <span class="oriel-guide__mini" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M5 6.5h10a3 3 0 0 1 0 6H9.5L6.5 15V12.2A3.2 3.2 0 0 1 5 6.5Z" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
                        </span>
                        <div>
                            <h3>{{ $copy->line('guide_write_title') }}</h3>
                            <p>{{ $copy->line('guide_write_text') }}</p>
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
                            <h3>{{ $copy->line('guide_voice_title') }}</h3>
                            <p>{{ $copy->line('guide_voice_text') }}</p>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="oriel-section oriel-section--tight">
        <div class="oriel-wrap oriel-guide__offer">
            <article class="oriel-guide__start">
                <h2>{{ $copy->line('guide_offer_title') }}</h2>
                <p class="oriel-guide__price"><b>{{ $copy->offerPrice() }}</b> <small>{{ $copy->line('guide_offer_unit') }}</small></p>
                <ul>
                    @foreach ($copy->offerPoints() as $point)
                        <li>
                            <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8.2 6.2 11.5 13 4.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>
                <div class="oriel-actions">
                    <a class="oriel-btn oriel-btn--solid" href="{{ $registerUrl }}">
                        {{ $copy->line('guide_exchange') }}
                        <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a class="oriel-btn oriel-btn--ghost oriel-btn--on-mint" href="{{ $ratesUrl }}">{{ $copy->line('guide_plans') }}</a>
                </div>
                <img class="oriel-guide__leaf" src="{{ asset('frontendassets/assets/img/oriel/leaf.png') }}" alt="">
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
                <h2>{{ $copy->line('guide_cta_title') }}</h2>
                <p>{{ $copy->line('guide_cta_text') }}</p>
                <a class="oriel-btn oriel-btn--light" href="{{ $registerUrl }}">
                    {{ $copy->line('guide_exchange') }}
                    <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
                <svg class="oriel-guide__cta-wave" viewBox="0 0 1440 220" preserveAspectRatio="none" aria-hidden="true">
                    <path fill="#187564" d="M0 86c180 42 340-36 560-6 190 26 340 52 560 14 140-16 230-4 320 10v116H0Z"/>
                    <path fill="#24967c" d="M0 128c200-30 380 40 620 12 210-24 360-8 540 18 120 16 200 4 280-10v72H0Z"/>
                    <path fill="#3aaa90" d="M0 164c220 28 400-22 640 8 200 24 380 6 540-14 90-10 170 4 260 10v52H0Z"/>
                </svg>
            </div>
            <p class="oriel-guide__disclaimer">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.5 21 20H3L12 3.5Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M12 9.5v5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="12" cy="17.2" r="0.8" fill="currentColor"/></svg>
                {{ $copy->line('guide_disclaimer') }}
            </p>
        </div>
    </section>
</main>
