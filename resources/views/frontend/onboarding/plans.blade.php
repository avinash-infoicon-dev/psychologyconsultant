@extends('frontend.layouts.guest')

@section('title', __('oriel.nav.rates'))

@section('content')
@php
    $copy = $copy ?? new \App\Support\RatesPageCopy(null, $plans ?? collect());
    $registerUrl = route('frontend.auth.register');
    $planCards = $copy->cards();
    $table = $copy->table();
    $faqs = $faqs ?? collect();
    $planUrl = function (?int $id) use ($registerUrl) {
        return $id ? route('frontend.onboarding.account', $id) : $registerUrl;
    };
@endphp

<main class="oriel-home oriel-rates">
    <section class="oriel-section oriel-rates__hero">
        <div class="oriel-wrap">
            <p class="oriel-rates__crumb">
                <a href="{{ route('frontend.home') }}">{{ __('oriel.nav.welcome') }}</a>
                <span aria-hidden="true">/</span>
                {{ $copy->line('crumb') }}
            </p>

            @if (session('onboarding_notice') || $errors->any())
                <p class="oriel-rates__notice">{{ session('onboarding_notice') ?: $errors->first() }}</p>
            @endif

            <div class="oriel-rates__hero-grid">
                <div>
                    <h1>{{ $copy->line('title') }}</h1>
                    <p>{{ $copy->line('text') }}</p>
                    <div class="oriel-actions">
                        <a class="oriel-btn oriel-btn--solid" href="#mensuel">{{ $copy->line('discover') }}</a>
                        <a class="oriel-btn oriel-btn--ghost" href="#comparatif">{{ $copy->line('compare') }}</a>
                    </div>
                </div>
                <article class="oriel-rates__what">
                    <h2>{{ $copy->line('what_title') }}</h2>
                    <ol>
                        @foreach ([1, 2] as $step)
                            <li>
                                <b>{{ $step }}</b>
                                <span>
                                    <strong>{{ $copy->line('what_'.$step.'_title', 'oriel.rates_page.what_steps.'.($step - 1).'.title') }}</strong>
                                    {{ $copy->line('what_'.$step.'_text', 'oriel.rates_page.what_steps.'.($step - 1).'.text') }}
                                </span>
                            </li>
                        @endforeach
                    </ol>
                    <p>{{ $copy->line('what_note') }}</p>
                </article>
            </div>
        </div>
    </section>

    @include('frontend.partials.rates-catalogue', [
        'copy' => $copy,
        'planUrl' => $planUrl,
        'showOnce' => true,
    ])

    <section class="oriel-section oriel-section--tight oriel-faq" id="faq">
        <div class="oriel-wrap oriel-rates__faq">
            <header>
                <p>{{ $copy->line('faq_kicker') }}</p>
                <h2>{{ $copy->line('faq_title', 'oriel.faq.title') }}</h2>
                <p>{{ $copy->line('faq_text') }}</p>
            </header>
            <div>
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
                    <a class="oriel-btn oriel-btn--ghost" href="{{ route('frontend.faq') }}">{{ __('oriel.faq.more') }}</a>
                </div>
            </div>
        </div>
    </section>

    <section class="oriel-speak">
        <div class="oriel-wrap oriel-rates__cta">
            <div>
                <h2>{{ $copy->line('cta_title') }}</h2>
                <p>{{ $copy->line('cta_text') }}</p>
            </div>
            <div class="oriel-actions">
                <a class="oriel-btn oriel-btn--light" href="#mensuel">{{ $copy->line('cta_plans') }}</a>
                <a class="oriel-btn oriel-btn--line-light" href="{{ $planUrl($copy->oncePlanId()) }}">{{ $copy->line('cta_once') }}</a>
            </div>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
  document.querySelectorAll('.oriel-rates a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function (event) {
      var id = (link.getAttribute('href') || '').slice(1);
      var target = id ? document.getElementById(id) : null;
      if (!target) {
        return;
      }
      event.preventDefault();
      var smoother = window.ScrollSmoother && ScrollSmoother.get();
      if (smoother) {
        var y = Math.max(0, target.getBoundingClientRect().top + smoother.scrollTop() - 110);
        smoother.scrollTo(y, false);
        window.scrollTo(0, y);
      } else {
        window.scrollTo({ top: target.getBoundingClientRect().top + window.scrollY - 110, behavior: 'smooth' });
      }
    });
  });
</script>
@endpush
