@extends('frontend.layouts.guest')

@section('title', __('oriel.nav.join'))

@section('content')
@php
    $registerUrl = route('frontend.auth.register', ['role' => 'psychologist']);
    $v = fn (string $file) => asset('frontendassets/assets/img/oriel/'.$file).'?v='.filemtime(public_path('frontendassets/assets/img/oriel/'.$file));
    $hero = $v('join-hero.jpg');
    $origin = $v('join-origin.jpg');
    $plant = $v('join-plant.jpg');
@endphp

<main class="oriel-home oriel-join">
    <section class="oriel-join__hero">
        <div class="oriel-wrap oriel-join__hero-grid">
            <div>
                <p class="oriel-join__kicker">{{ __('oriel.join_page.kicker') }}</p>
                <h1>
                    <span>{{ __('oriel.join_page.title_1') }}</span>
                    <span>{{ __('oriel.join_page.title_2') }}</span>
                </h1>
                <p>{{ __('oriel.join_page.text') }}</p>
                <a class="oriel-btn oriel-btn--solid" href="{{ $registerUrl }}">
                    {{ __('oriel.join_page.button') }}
                    <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>
            <img src="{{ $hero }}" alt="">
        </div>
        <svg class="oriel-join__wave" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#f6f3eb" d="M0 58C280 88 520 24 820 42C1100 58 1260 22 1440 36V90H0Z"/>
        </svg>
    </section>

    <section class="oriel-section">
        <div class="oriel-wrap">
            <h2>{{ __('oriel.join_page.why_title') }}</h2>
            <div class="oriel-join__reasons">
                @foreach (__('oriel.join_page.reasons') as $reason)
                    <article>
                        <span aria-hidden="true">
                            @if ($loop->iteration === 1)
                                <svg viewBox="0 0 32 32"><rect x="6.5" y="8" width="19" height="16.5" rx="3" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M6.5 13h19M11 6.5V9M21 6.5V9" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            @elseif ($loop->iteration === 2)
                                <svg viewBox="0 0 32 32"><path d="M7 8.5h12.5a4 4 0 0 1 0 8H13l-4.2 3.4V16.2A4.2 4.2 0 0 1 7 8.5Z" fill="none" stroke="currentColor" stroke-width="1.7"/></svg>
                            @elseif ($loop->iteration === 3)
                                <svg viewBox="0 0 32 32"><rect x="8" y="14" width="16" height="11" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M11.5 14v-2.5a4.5 4.5 0 0 1 9 0V14" fill="none" stroke="currentColor" stroke-width="1.7"/></svg>
                            @else
                                <svg viewBox="0 0 32 32"><circle cx="16" cy="11" r="4" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M7.5 25.5c1.4-4.2 4.4-6.3 8.5-6.3s7.1 2.1 8.5 6.3" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            @endif
                        </span>
                        <h3>{{ $reason['title'] }}</h3>
                        <p>{{ $reason['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="oriel-section oriel-section--tight">
        <div class="oriel-wrap">
            <h2>{{ __('oriel.join_page.how_title') }}</h2>
            <ol class="oriel-join__steps">
                @foreach (__('oriel.join_page.steps') as $step)
                    <li>
                        <b>{{ $loop->iteration }}</b>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="oriel-section oriel-section--tight">
        <div class="oriel-wrap oriel-join__who">
            <div>
                <h2>{{ __('oriel.join_page.who_title') }}</h2>
                <p>{{ __('oriel.join_page.who_text') }}</p>
            </div>
            <ul>
                @foreach (__('oriel.join_page.who_points') as $point)
                    <li>
                        <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8.2 6.2 11.5 13 4.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        {{ $point }}
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="oriel-section">
        <div class="oriel-wrap">
            <article class="oriel-join__origin">
                <img src="{{ $origin }}" alt="">
                <div>
                    <p>{{ __('oriel.join_page.origin_kicker') }}</p>
                    <h2>{{ __('oriel.join_page.origin_title') }}</h2>
                    <p>{{ __('oriel.join_page.origin_text') }}</p>
                </div>
            </article>
        </div>
    </section>

    <section class="oriel-section oriel-section--tight">
        <div class="oriel-wrap oriel-join__cta">
            <div>
                <h2>{{ __('oriel.join_page.cta_title') }}</h2>
                <p>{{ __('oriel.join_page.cta_text') }}</p>
                <a class="oriel-btn oriel-btn--solid" href="{{ $registerUrl }}">
                    {{ __('oriel.join_page.button') }}
                    <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>
            <img src="{{ $plant }}" alt="">
        </div>
    </section>
</main>
@endsection
