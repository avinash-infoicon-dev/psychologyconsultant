@php
    $registerUrl = route('frontend.auth.register');
    $ratesUrl = route('frontend.onboarding.plans');
    $copy = new \App\Support\FaqPageCopy($page ?? null);
@endphp

<main class="oriel-home oriel-faqpage">
    <section class="oriel-section oriel-faqpage__hero">
        <div class="oriel-wrap">
            <p class="oriel-rates__crumb">
                <a href="{{ route('frontend.home') }}">{{ __('oriel.nav.welcome') }}</a>
                <span aria-hidden="true">/</span>
                {{ $copy->line('faqpage_crumb', 'oriel.nav.faq') }}
            </p>
            <div class="oriel-faqpage__head">
                <div>
                    <h1>{{ $copy->line('faqpage_title', 'oriel.faq.title') }}</h1>
                    <p>{{ $copy->line('faqpage_text', 'oriel.faq.text') }}</p>
                </div>
                <div class="oriel-actions">
                    <a class="oriel-btn oriel-btn--solid" href="{{ $registerUrl }}">
                        {{ $copy->line('faqpage_exchange', 'oriel.hero.exchange') }}
                        <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                    <a class="oriel-btn oriel-btn--ghost" href="{{ $ratesUrl }}">{{ $copy->line('faqpage_rates', 'oriel.hero.rates') }}</a>
                </div>
            </div>
        </div>
    </section>

    <section class="oriel-section oriel-section--tight oriel-faq">
        <div class="oriel-wrap oriel-faqpage__grid">
            <aside class="oriel-faqpage__aside">
                <p>{{ $copy->line('faqpage_aside_kicker', 'oriel.faq_page.aside_kicker') }}</p>
                <h2>{{ $copy->line('faqpage_aside_title', 'oriel.faq_page.aside_title') }}</h2>
                <p>{{ $copy->line('faqpage_aside_text', 'oriel.faq_page.aside_text') }}</p>
                <a href="{{ $ratesUrl }}">{{ $copy->line('faqpage_aside_link', 'oriel.faq_page.aside_link') }}</a>
            </aside>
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
        </div>
    </section>

    <section class="oriel-speak">
        <div class="oriel-wrap oriel-faqpage__cta">
            <div>
                <h2>{{ $copy->line('faqpage_cta_title', 'oriel.faq_page.cta_title') }}</h2>
                <p>{{ $copy->line('faqpage_cta_text', 'oriel.faq_page.cta_text') }}</p>
            </div>
            <a class="oriel-btn oriel-btn--light" href="{{ $registerUrl }}">{{ $copy->line('faqpage_cta_button', 'oriel.speak.button') }}</a>
        </div>
    </section>
</main>
