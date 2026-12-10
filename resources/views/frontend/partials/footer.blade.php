@php
    $legal = [
        'terms-and-conditions' => __('oriel.footer.terms'),
        'cookie-policy' => __('oriel.footer.cookies'),
        'privacy-policy' => __('oriel.footer.privacy'),
        'gdpr-policy' => __('oriel.footer.gdpr'),
        'legal-notice' => __('oriel.footer.legal'),
    ];
@endphp

<footer class="oriel-footer">
    <div class="oriel-footer__inner">
        <a href="{{ route('frontend.home') }}" class="oriel-footer__brand">
            @include('frontend.partials.oriel-logo', ['light' => true])
        </a>

        <nav class="oriel-footer__links" aria-label="{{ __('oriel.footer.legal') }}">
            @foreach ($legal as $slug => $label)
                <a href="{{ route('frontend.cms.pages.show', $slug) }}">
                    <span>{{ $label }}</span>
                    <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M6 3.5 10.5 8 6 12.5" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            @endforeach
        </nav>

        <div class="oriel-footer__support">
            <span class="oriel-footer__mail" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M4 6.5h16v11H4z" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="m5 7.5 7 6 7-6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
            <div>
                <p class="text-white">{{ __('oriel.footer.support') }}</p>
                <a href="mailto:{{ __('oriel.footer.email') }}">{{ __('oriel.footer.email') }}</a>
            </div>
        </div>
    </div>
    <p class="oriel-footer__copy">&copy; {{ date('Y') }} {{ __('oriel.brand') }}. {{ __('oriel.footer.rights') }}</p>
    <div class="oriel-footer__wave" aria-hidden="true">
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
            <rect width="1440" height="120" fill="transparent"/>
            <path fill="#1f8f7a" d="M0 28c220 42 380-36 620-8 210 24 360 52 560 18 120-20 180-6 260 8v74H0Z"/>
            <path fill="#c5eadc" d="M0 58c200-28 420 36 660 12 220-22 340-8 520 16 110 14 180 4 260-8v42H0Z"/>
            <path fill="#0b4a40" d="M0 86c240 22 420-16 680 6 200 16 360 4 520-10 90-6 170 2 240 6v32H0Z"/>
        </svg>
    </div>
</footer>
