@php
  $headerMenus = app(\App\Services\Cms\CmsMenuService::class)->forLocation('header');
  $site = app(\App\Services\Cms\CmsSiteSettingService::class)->current();
  $chrome = \App\Support\ChromeCopy::current();
  $signedIn = auth()->user();
  $siteUser = ($signedIn && ($signedIn->isPatient() || $signedIn->isPsychologist())) ? $signedIn : null;
  $siteBrand = $site->brandName();
  $siteTagline = $site->taglineText();
  $siteLogo = $site->logoUrl();
  $siteLogoDark = $site->logoUrl('dark');
@endphp

{{-- Design chrome + header (from projectinfo/frontend_design/online-psychology/lib/header.php) --}}
<!-- Begin magic cursor -->
<div id="magic-cursor">
    <div id="ball"></div>
</div>
<!-- End magic cursor -->

<!-- preloader -->
<div id="preloader">
    <div class="preloader">
        <span></span>
        <span></span>
    </div>
</div>
<!-- preloader end  -->

<!-- back to top start -->
<div class="back-to-top-wrapper">
    <button id="back_to_top" type="button" class="back-to-top-btn">
        <i class="fas fa-arrow-up"></i>
    </button>
</div>
<!-- back to top end -->

<!-- tp-offcanvus-area-start -->
<div class="tp-offcanvas-area">
    <div class="tp-offcanvas-wrapper @@class">
        <div class="tp-offcanvas-top d-flex align-items-center justify-content-between">
            <div class="tp-offcanvas-logo">
                <a href="{{ route('frontend.home') }}">
                    @include('frontend.partials.oriel-logo')
                </a>
            </div>
            <div class="tp-offcanvas-close">
                <button class="tp-offcanvas-close-btn" type="button">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="tp-offcanvas-main">
            {{-- Cloned from desktop nav by assets/js/main.js --}}
            <div class="tp-offcanvas-menu d-xl-none">
                <nav></nav>
            </div>
            <div class="tp-offcanvas-content d-none d-xl-block">
                <h3 class="tp-offcanvas-title">{{ $chrome->line('brand', 'oriel.brand') }}</h3>
                <p>{{ $chrome->line('tagline', 'oriel.tagline') }}</p>
            </div>
            <div class="tp-offcanvas-contact">
                <h3 class="tp-offcanvas-title sm">{{ $chrome->line('footer_support', 'oriel.footer.support') }}</h3>
                <ul>
                    <li><a href="mailto:{{ $chrome->line('footer_email', 'oriel.footer.email') }}">{{ $chrome->line('footer_email', 'oriel.footer.email') }}</a></li>
                    {{-- Previous hardcoded contact:
                    <li><a href="tel:+18005551234">+1 (800) 555-1234</a></li>
                    <li><a href="mailto:support@mindlawconnect.com">support@mindlawconnect.com</a></li>
                    <li><a href="#">Available 24/7 Online Worldwide</a></li>
                    --}}
                    @if ($siteUser)
                      @if ($siteUser->isPatient())
                        <li><a href="{{ route('frontend.patient.dashboard') }}">{{ __('frontend.nav.dashboard') }}</a></li>
                      @elseif ($siteUser->isPsychologist())
                        <li><a href="{{ route('frontend.psychologist.dashboard') }}">{{ __('frontend.nav.dashboard') }}</a></li>
                      @endif
                      <li>
                        <form action="{{ route('frontend.auth.logout') }}" method="post">
                          @csrf
                          @method('DELETE')
                          <button type="submit">{{ __('frontend.nav.logout') }}</button>
                        </form>
                      </li>
                    @else
                      <li><a href="{{ route('frontend.auth.login') }}">{{ $chrome->line('nav_login', 'oriel.nav.login') }}</a></li>
                      <li><a href="{{ route('frontend.auth.register') }}">{{ $chrome->line('nav_start', 'oriel.nav.start') }}</a></li>
                      <li><a href="{{ route('frontend.join') }}">{{ $chrome->line('nav_join', 'oriel.nav.join') }}</a></li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="body-overlay"></div>
<!-- tp-offcanvus-area-end -->

<!-- search area start -->
<div class="tp-search-area p-relative">
    <div class="tp-search-close">
        <button class="tp-search-close-btn" type="button">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
<div class="body-overlay"></div>
<!-- search area end -->

<header class="oriel-header">
    <div id="header-sticky" class="tp-header-area oriel-header__bar header-transparent">
        <div class="oriel-header__inner">
            <a href="{{ route('frontend.home') }}" class="oriel-header__brand">
                @include('frontend.partials.oriel-logo')
            </a>

            <div class="tp-header-menu oriel-header__nav d-none d-xl-flex">
                <nav class="tp-mobile-menu-active">
                    <ul>
                        <li class="@if(request()->routeIs('frontend.home')) active @endif">
                            <a href="{{ route('frontend.home') }}">{{ $chrome->line('nav_welcome', 'oriel.nav.welcome') }}</a>
                        </li>
                        <li class="@if(request()->routeIs('frontend.about')) active @endif">
                            <a href="{{ route('frontend.about') }}">{{ $chrome->line('nav_how', 'oriel.nav.how') }}</a>
                        </li>
                        <li class="@if(request()->routeIs('frontend.services', 'frontend.services.show')) active @endif">
                            <a href="{{ route('frontend.services') }}">{{ $chrome->line('nav_psychologists', 'oriel.nav.psychologists') }}</a>
                        </li>
                        <li class="@if(request()->routeIs('frontend.onboarding.*', 'frontend.patient.subscription.*')) active @endif">
                            <a href="{{ $siteUser?->isPatient() ? route('frontend.patient.subscription.index') : route('frontend.onboarding.plans') }}">{{ $chrome->line('nav_rates', 'oriel.nav.rates') }}</a>
                        </li>
                        <li class="@if(request()->routeIs('frontend.faq')) active @endif">
                            <a href="{{ route('frontend.faq') }}">{{ $chrome->line('nav_faq', 'oriel.nav.faq') }}</a>
                        </li>
                        <li class="oriel-nav__join @if(request()->routeIs('frontend.join')) active @endif">
                            <a href="{{ route('frontend.join') }}">
                                <span>{{ $chrome->line('nav_join', 'oriel.nav.join') }}</span>
                                <small>{{ $chrome->line('nav_join_sub', 'oriel.nav.join_sub') }}</small>
                            </a>
                        </li>
                        @if ($siteUser?->isPatient())
                                <li class="oriel-nav__mobile-only @if(request()->routeIs('frontend.patient.dashboard')) active @endif">
                                    <a href="{{ route('frontend.patient.dashboard') }}">{{ __('frontend.nav.dashboard') }}</a>
                                </li>
                        @elseif ($siteUser?->isPsychologist())
                                <li class="oriel-nav__mobile-only @if(request()->routeIs('frontend.psychologist.dashboard')) active @endif">
                                    <a href="{{ route('frontend.psychologist.dashboard') }}">{{ __('frontend.nav.dashboard') }}</a>
                                </li>
                        @endif
                    </ul>
                </nav>
            </div>

            <div class="oriel-header__actions">
                @include('frontend.partials.header-message-bell')
                @include('frontend.partials.language-dropdown')

                @if ($siteUser)
                    @if ($siteUser->isPatient())
                        <a href="{{ route('frontend.patient.dashboard') }}" class="oriel-btn oriel-btn--ghost d-none d-lg-inline-flex">{{ __('frontend.nav.dashboard') }}</a>
                    @elseif ($siteUser->isPsychologist())
                        <a href="{{ route('frontend.psychologist.dashboard') }}" class="oriel-btn oriel-btn--ghost d-none d-lg-inline-flex">{{ __('frontend.nav.dashboard') }}</a>
                    @endif
                    <form action="{{ route('frontend.auth.logout') }}" method="post" class="d-none d-lg-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="oriel-btn oriel-btn--solid">{{ __('frontend.nav.logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('frontend.auth.login') }}" class="oriel-btn oriel-btn--ghost d-none d-lg-inline-flex">{{ $chrome->line('nav_login', 'oriel.nav.login') }}</a>
                    <a href="{{ route('frontend.auth.register') }}" class="oriel-btn oriel-btn--solid d-none d-md-inline-flex">{{ $chrome->line('nav_start', 'oriel.nav.start') }}</a>
                @endif

                <button class="tp-offcanvas-open-btn oriel-header__burger d-xl-none" type="button" aria-label="Menu">
                    <i></i><i></i><i></i>
                </button>
            </div>
        </div>
    </div>
</header>

@if (false)
{{-- Previous functional header (kept for reference) --}}
<header class="fe-header">
  <div class="fe-container fe-header__inner">
    <a href="{{ route('frontend.home') }}" class="fe-brand">
      <span class="fe-brand__icon"><i class="bi bi-heart-pulse-fill"></i></span>
      {{ __('frontend.brand') }}
    </a>

    <button class="fe-mobile-toggle" type="button" data-fe-mobile-toggle aria-label="Menu">
      <i class="bi bi-list"></i>
    </button>

    <nav class="fe-nav" data-fe-nav>
      @foreach ($headerMenus as $item)
        @if (! empty($item['children']))
          <div class="fe-nav__dropdown">
            <a href="{{ $item['href'] }}" target="{{ $item['target'] }}" class="fe-nav__link">
              @if ($item['icon'])<i class="{{ $item['icon'] }}"></i>@endif
              {{ $item['title'] }}
              <i class="bi bi-chevron-down fe-nav__chevron"></i>
            </a>
            <div class="fe-nav__submenu">
              @foreach ($item['children'] as $child)
                <a href="{{ $child['href'] }}" target="{{ $child['target'] }}">
                  @if ($child['icon'])<i class="{{ $child['icon'] }}"></i>@endif
                  {{ $child['title'] }}
                </a>
              @endforeach
            </div>
          </div>
        @else
          <a
            href="{{ $item['href'] }}"
            target="{{ $item['target'] }}"
            class="fe-nav__link @if(url()->current() === url($item['href'])) active @endif"
          >
            @if ($item['icon'])<i class="{{ $item['icon'] }}"></i>@endif
            {{ $item['title'] }}
          </a>
        @endif
      @endforeach

      @auth
        @if (auth()->user()->isPatient())
          <a href="{{ route('frontend.patient.dashboard') }}" class="fe-nav__link @if(request()->routeIs('frontend.patient.dashboard')) active @endif">
            {{ __('frontend.nav.dashboard') }}
          </a>
        @elseif (auth()->user()->isPsychologist())
          <a href="{{ route('frontend.psychologist.dashboard') }}" class="fe-nav__link @if(request()->routeIs('frontend.psychologist.dashboard')) active @endif">
            {{ __('frontend.nav.dashboard') }}
          </a>
        @endif
      @endauth
    </nav>

    <div class="fe-header__actions">
      @include('frontend.partials.header-message-bell')
      {{--@include('frontend.partials.theme-toggle')--}}
      @include('frontend.partials.language-dropdown')

      @auth
        <form action="{{ route('frontend.auth.logout') }}" method="post" class="fe-header__logout">
          @csrf
          @method('DELETE')
          {{-- Legacy full outline button size:
          <button type="submit" class="fe-btn fe-btn--outline">{{ __('frontend.nav.logout') }}</button>
          --}}
          <button type="submit" class="fe-btn fe-btn--outline fe-btn--header">{{ __('frontend.nav.logout') }}</button>
        </form>
      @else
        <a href="{{ route('frontend.auth.login') }}" class="fe-btn fe-btn--ghost fe-btn--header">{{ __('frontend.nav.login') }}</a>
        <a href="{{ route('frontend.auth.register') }}" class="fe-btn fe-btn--primary fe-btn--header">{{ __('frontend.nav.register') }}</a>
      @endauth
    </div>
  </div>
</header>
@endif
