@php($logoFile = ! empty($light) ? 'logo-light.png' : 'logo.png')
<img
    class="oriel-logo"
    src="{{ \App\Support\PublicMedia::versionedAssetHref('frontendassets/assets/img/oriel/'.$logoFile) }}"
    alt="{{ __('oriel.brand') }} — {{ __('oriel.tagline') }}"
>
