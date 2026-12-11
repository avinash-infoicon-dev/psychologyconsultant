@extends('frontend.layouts.guest')

@section('title', __('oriel.nav.rates'))

@section('content')
@php
    $registerUrl = route('frontend.auth.register');
    $plans = __('oriel.pricing.plans');
@endphp

<main class="oriel-home oriel-rates">
    <section class="oriel-section oriel-rates__hero">
        <div class="oriel-wrap">
            <p class="oriel-rates__crumb">
                <a href="{{ route('frontend.home') }}">{{ __('oriel.nav.welcome') }}</a>
                <span aria-hidden="true">/</span>
                {{ __('oriel.rates_page.crumb') }}
            </p>

            @if (session('onboarding_notice') || $errors->any())
                <p class="oriel-rates__notice">{{ session('onboarding_notice') ?: $errors->first() }}</p>
            @endif

            <div class="oriel-rates__hero-grid">
                <div>
                    <h1>{{ __('oriel.rates_page.title') }}</h1>
                    <p>{{ __('oriel.rates_page.text') }}</p>
                    <div class="oriel-actions">
                        <a class="oriel-btn oriel-btn--solid" href="#mensuel">{{ __('oriel.rates_page.discover') }}</a>
                        <a class="oriel-btn oriel-btn--ghost" href="#comparatif">{{ __('oriel.rates_page.compare') }}</a>
                    </div>
                </div>
                <article class="oriel-rates__what">
                    <h2>{{ __('oriel.rates_page.what_title') }}</h2>
                    <ol>
                        @foreach (__('oriel.rates_page.what_steps') as $step)
                            <li>
                                <b>{{ $loop->iteration }}</b>
                                <span>
                                    <strong>{{ $step['title'] }}</strong>
                                    {{ $step['text'] }}
                                </span>
                            </li>
                        @endforeach
                    </ol>
                    <p>{{ __('oriel.rates_page.what_note') }}</p>
                </article>
            </div>
        </div>
    </section>

    <section class="oriel-section oriel-section--tight" id="formules">
        <div class="oriel-wrap">
            <header class="oriel-rates__block">
                <h2>{{ __('oriel.rates_page.once_title') }}</h2>
                <p>{{ __('oriel.rates_page.once_text') }}</p>
            </header>
            <article class="oriel-once">
                <div>
                    <h3>{{ __('oriel.rates_page.once_name') }}</h3>
                    <p>{{ __('oriel.rates_page.once_desc') }}</p>
                </div>
                <div>
                    <strong>{{ __('oriel.rates_page.once_count') }}</strong>
                    <span>{{ __('oriel.rates_page.once_delay') }}</span>
                    <span>{{ __('oriel.rates_page.once_mode') }}</span>
                </div>
                <div class="oriel-once__buy">
                    <p><b>{{ __('oriel.rates_page.once_price') }}</b> <small>{{ __('oriel.rates_page.once_unit') }}</small></p>
                    <a class="oriel-btn oriel-btn--ghost" href="{{ $registerUrl }}">{{ __('oriel.rates_page.once_button') }}</a>
                </div>
            </article>
        </div>
    </section>

    <section class="oriel-section oriel-section--tight" id="mensuel">
        <div class="oriel-wrap">
            <div class="oriel-pricing__subhead">
                <div>
                    <h2>{{ __('oriel.rates_page.monthly_title') }}</h2>
                    <p>{{ __('oriel.rates_page.monthly_text') }}</p>
                </div>
                <a href="#comparatif">{{ __('oriel.rates_page.compare_link') }}</a>
            </div>
            <div class="oriel-plans">
                @foreach ($plans as $key => $plan)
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

    <section class="oriel-section" id="comparatif">
        <div class="oriel-wrap">
            <header class="oriel-rates__block">
                <h2>{{ __('oriel.rates_page.table_title') }}</h2>
                <p>{{ __('oriel.rates_page.table_text') }}</p>
            </header>
            <div class="oriel-rates__table-wrap">
                <table class="oriel-rates__table">
                    <thead>
                        <tr>
                            <th>{{ __('oriel.rates_page.table_feature') }}</th>
                            @foreach (__('oriel.rates_page.columns') as $column)
                                <th>{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (__('oriel.rates_page.rows') as $row)
                            <tr @class(['is-strong' => ! empty($row['strong'])])>
                                <th>{{ $row['label'] }}</th>
                                @if (isset($row['checks']))
                                    @foreach ($row['checks'] as $checked)
                                        <td>
                                            @if ($checked)
                                                <svg viewBox="0 0 16 16" aria-label="{{ __('oriel.rates_page.choose') }}"><path d="M3 8.2 6.2 11.5 13 4.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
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
                            <th>{{ __('oriel.rates_page.choose_row') }}</th>
                            <td><a class="oriel-btn oriel-btn--solid oriel-btn--block" href="{{ $registerUrl }}">{{ __('oriel.rates_page.once_button') }}</a></td>
                            @foreach ($plans as $plan)
                                <td><a class="oriel-btn oriel-btn--solid oriel-btn--block" href="{{ $registerUrl }}">{{ __('oriel.rates_page.choose') }}</a></td>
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
                <p>{{ __('oriel.rates_page.faq_kicker') }}</p>
                <h2>{{ __('oriel.faq.title') }}</h2>
                <p>{{ __('oriel.rates_page.faq_text') }}</p>
            </header>
            <div class="oriel-faq__list">
                @foreach (__('oriel.faq.items') as $item)
                    <details @if ($loop->first) open @endif>
                        <summary>{{ $item['q'] }}</summary>
                        <p>{{ $item['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="oriel-speak">
        <div class="oriel-wrap oriel-rates__cta">
            <div>
                <h2>{{ __('oriel.rates_page.cta_title') }}</h2>
                <p>{{ __('oriel.rates_page.cta_text') }}</p>
            </div>
            <div class="oriel-actions">
                <a class="oriel-btn oriel-btn--light" href="#mensuel">{{ __('oriel.rates_page.cta_plans') }}</a>
                <a class="oriel-btn oriel-btn--line-light" href="{{ $registerUrl }}">{{ __('oriel.rates_page.cta_once') }}</a>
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
