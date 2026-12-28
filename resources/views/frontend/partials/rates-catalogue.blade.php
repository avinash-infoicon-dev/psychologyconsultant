@php
    $copy = $copy ?? new \App\Support\RatesPageCopy(null, $plans ?? collect());
    $planCards = $copy->cards();
    $table = $copy->table();
    $planUrl = $planUrl ?? function (?int $id) {
        return $id ? route('frontend.onboarding.account', $id) : route('frontend.auth.register');
    };
    $showOnce = $showOnce ?? true;
    $currentPlanId = $currentPlanId ?? null;
    $extraBuyUrl = $extraBuyUrl ?? null;
    $accountLayout = $accountLayout ?? false;
@endphp

<div class="oriel-home oriel-rates{{ $accountLayout ? ' oriel-rates--account' : '' }}">
    @if ($showOnce)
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
    @endif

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
                            @if ($currentPlanId && (int) $plan['id'] === (int) $currentPlanId)
                                <span class="oriel-btn oriel-btn--solid oriel-btn--block" aria-disabled="true">{{ __('frontend.subscription.status_active') }}</span>
                            @else
                                <a class="oriel-btn oriel-btn--solid oriel-btn--block" href="{{ $planUrl($plan['id']) }}">{{ __('oriel.pricing.choose', ['name' => $plan['name']]) }}</a>
                            @endif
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
                <div class="oriel-extra__buy">
                    <p><b>{{ $copy->extraPrice() }}</b> <small>{{ $copy->line('extra_unit', 'oriel.pricing.extra_unit') }}</small></p>
                    @if ($extraBuyUrl)
                        <a class="oriel-btn oriel-btn--ghost" href="{{ $extraBuyUrl }}">{{ __('frontend.subscription.buy') }}</a>
                    @endif
                </div>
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
                            @if ($showOnce && $copy->oncePlanId())
                                <td><a class="oriel-btn oriel-btn--solid oriel-btn--block" href="{{ $planUrl($copy->oncePlanId()) }}">{{ $copy->line('once_button') }}</a></td>
                            @elseif (! $showOnce)
                                <td></td>
                            @endif
                            @foreach ($planCards as $plan)
                                <td>
                                    @if ($currentPlanId && (int) $plan['id'] === (int) $currentPlanId)
                                        <span class="oriel-btn oriel-btn--solid oriel-btn--block" aria-disabled="true">{{ __('frontend.subscription.status_active') }}</span>
                                    @else
                                        <a class="oriel-btn oriel-btn--solid oriel-btn--block" href="{{ $planUrl($plan['id']) }}">{{ $copy->line('choose') }}</a>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>
