@php
    $termsPage = $termsPage ?? null;
    $privacyPage = $privacyPage ?? null;
@endphp
<div class="oriel-consent" id="orielConsentModal" hidden>
    <div class="oriel-consent__backdrop" data-consent-close></div>
    <div class="oriel-consent__dialog" role="dialog" aria-modal="true" aria-labelledby="orielConsentTitle">
        <header class="oriel-consent__head">
            <h2 id="orielConsentTitle"></h2>
            <button type="button" class="oriel-consent__close" data-consent-close aria-label="{{ __('frontend.auth.consent_close') }}">&times;</button>
        </header>
        <div class="oriel-consent__body" id="orielConsentBody"></div>
        <footer class="oriel-consent__foot">
            <button type="button" class="oriel-btn oriel-btn--ghost" data-consent-close>{{ __('frontend.auth.consent_close') }}</button>
            <button type="button" class="oriel-btn oriel-btn--solid" id="orielConsentAccept">{{ __('frontend.auth.consent_accept') }}</button>
        </footer>
    </div>
</div>
<template id="orielConsentTerms">
    <h3>{{ $termsPage?->title ?: __('frontend.auth.accept_terms') }}</h3>
    <div class="oriel-legal__body">{!! nl2br(e($termsPage?->displayContent() ?: '')) !!}</div>
</template>
<template id="orielConsentPrivacy">
    <h3>{{ $privacyPage?->title ?: __('frontend.auth.accept_privacy') }}</h3>
    <div class="oriel-legal__body">{!! nl2br(e($privacyPage?->displayContent() ?: '')) !!}</div>
</template>
