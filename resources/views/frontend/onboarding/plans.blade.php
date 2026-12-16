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

    <section class="oriel-section oriel-section--tight" id="formules">
        <div class="oriel-wrap">
            <header class="oriel-rates__block">
                <h2>{{ $copy->line('once_title') }}</h2>
                <p>{{ $copy->line('once_text') }}</p>
            </header>
            <article class="oriel-once">
                <div>
                    <h3>{{ $copy->line('once_name') }}</h3>
                    <p>{{ $copy->line('once_desc') }}</p>
                </div>
                <div>
                    <strong>{{ $copy->onceCount() }}</strong>
                    <span>{{ $copy->line('once_delay') }}</span>
                    <span>{{ $copy->line('once_mode') }}</span>
                </div>
                <div class="oriel-once__buy">
                    <p><b>{{ $copy->oncePrice() }}</b> <small>{{ $copy->line('once_unit') }}</small></p>
                    <a class="oriel-btn oriel-btn--ghost" href="{{ $planUrl($copy->oncePlanId()) }}">{{ $copy->line('once_button') }}</a>
                </div>
            </article>
        </div>
    </section>

    <section class="oriel-section oriel-section--tight" id="mensuel">
        <div class="oriel-wrap">
            <div class="oriel-pricing__subhead">
                <div>
                    <h2>{{ $copy->line('monthly_title') }}</h2>
                    <p>{{ $copy->line('monthly_text') }}</p>
                </div>
                <a href="#comparatif">{{ $copy->line('compare_link') }}</a>
            </div>
            <div class="oriel-plans">
                @foreach ($planCards as $plan)
                    <article class="oriel-plan oriel-plan--{{ $plan['key'] }}">
                        <div class="oriel-plan__top">
                            <h3>{{ $plan['name'] }}</h3>
                            <p>{{ $plan['text'] }}</p>
                            <p class="oriel-plan__count"><b>{{ $plan['count'] }}</b> <span>{{ $copy->line('per_month', 'oriel.pricing.per_month') }}</span></p>
                            <div class="oriel-plan__meter" aria-hidden="true">
                                @for ($i = 0; $i < (int) $plan['count']; $i++)
                                    <i></i>
                                @endfor
                            </div>
                        </div>
                        <div class="oriel-plan__body">
                            <dl>
                                <div>
                                    <dt>{{ $copy->line('delay_label', 'oriel.pricing.delay_label') }}</dt>
                                    <dd>{{ $plan['delay'] }}@if ($plan['delay_sub'])<small>{{ $plan['delay_sub'] }}</small>@endif</dd>
                                </div>
                                <div>
                                    <dt>{{ $copy->line('modes_label', 'oriel.pricing.modes_label') }}</dt>
                                    <dd>{{ $plan['modes'] }}@if ($plan['modes_sub'])<small>{{ $plan['modes_sub'] }}</small>@endif</dd>
                                </div>
                            </dl>
                            <p class="oriel-plan__price"><b>{{ $plan['price'] }}</b> <small>{{ $copy->line('per_month_price', 'oriel.pricing.per_month_price') }}</small></p>
                            <a class="oriel-btn oriel-btn--solid oriel-btn--block" href="{{ $planUrl($plan['id']) }}">{{ __('oriel.pricing.choose', ['name' => $plan['name']]) }}</a>
                        </div>
                    </article>
                @endforeach
            </div>
            <p class="oriel-pricing__note">{{ $copy->line('fair_use', 'oriel.pricing.fair_use') }}</p>

            <article class="oriel-extra">
                <div>
                    <h3>{{ $copy->line('extra_title', 'oriel.pricing.extra_title') }}</h3>
                    <p>{{ $copy->line('extra_text', 'oriel.pricing.extra_text') }}</p>
                </div>
                <p><b>{{ $copy->extraPrice() }}</b> <small>{{ $copy->line('extra_unit', 'oriel.pricing.extra_unit') }}</small></p>
            </article>
        </div>
    </section>

    <section class="oriel-section" id="comparatif">
        <div class="oriel-wrap">
            <header class="oriel-rates__block">
                <h2>{{ $copy->line('table_title') }}</h2>
                <p>{{ $copy->line('table_text') }}</p>
            </header>
            <div class="oriel-rates__table-wrap">
                <table class="oriel-rates__table">
                    <thead>
                        <tr>
                            <th>{{ $copy->line('table_feature') }}</th>
                            @foreach ($table['columns'] as $column)
                                <th>{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($table['rows'] as $row)
                            <tr @class(['is-strong' => ! empty($row['strong'])])>
                                <th>{{ $row['label'] }}</th>
                                @if (is_array($row['checks']))
                                    @foreach ($row['checks'] as $checked)
                                        <td>
                                            @if ($checked)
                                                <svg viewBox="0 0 16 16" aria-label="{{ $copy->line('choose') }}"><path d="M3 8.2 6.2 11.5 13 4.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            @else
                                                <span aria-hidden="true">—</span>
                                            @endif
                                        </td>
                                    @endforeach
                                @else
                                    @foreach ($row['cells'] as $cell)
                                        <td>{{ $cell }}</td>
                                    @endforeach
                                @endif
                            </tr>
                        @endforeach
                        <tr class="oriel-rates__choose">
                            <th>{{ $copy->line('choose_row') }}</th>
                            @if ($copy->oncePlanId())
                                <td><a class="oriel-btn oriel-btn--solid oriel-btn--block" href="{{ $planUrl($copy->oncePlanId()) }}">{{ $copy->line('once_button') }}</a></td>
                            @endif
                            @foreach ($planCards as $plan)
                                <td><a class="oriel-btn oriel-btn--solid oriel-btn--block" href="{{ $planUrl($plan['id']) }}">{{ $copy->line('choose') }}</a></td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="oriel-section oriel-section--tight oriel-faq" id="faq">
        <div class="oriel-wrap oriel-rates__faq">
            <header>
                <p>{{ $copy->line('faq_kicker') }}</p>
                <h2>{{ $copy->line('faq_title', 'oriel.faq.title') }}</h2>
                <p>{{ $copy->line('faq_text') }}</p>
            </header>
            <div class="oriel-faq__list">
                @foreach ($faqs as $item)
                    @if ($item->question)
                        <details name="oriel-faq" @if ($loop->first) open @endif>
                            <summary>{{ $item->question }}</summary>
                            <p>{{ $item->answer }}</p>
                        </details>
                    @endif
                @endforeach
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
