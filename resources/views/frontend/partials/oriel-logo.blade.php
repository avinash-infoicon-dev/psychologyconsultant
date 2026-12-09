@php($logoFile = ! empty($light) ? 'logo-light.png' : 'logo.png')
<img
    class="oriel-logo"
    src="{{ asset('frontendassets/assets/img/oriel/'.$logoFile) }}"
    alt="{{ __('oriel.brand') }} — {{ __('oriel.tagline') }}"
>
