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
                <p>{{ __('oriel.footer.support') }}</p>
                <a href="mailto:{{ __('oriel.footer.email') }}">{{ __('oriel.footer.email') }}</a>
            </div>
        </div>
    </div>
    <p class="oriel-footer__copy">&copy; {{ date('Y') }} {{ __('oriel.brand') }}. {{ __('oriel.footer.rights') }}</p>
</footer>
