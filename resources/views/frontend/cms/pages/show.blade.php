@extends('frontend.layouts.guest')

@section('title', $page->isAboutTemplate() ? __('oriel.nav.how') : ($page->isServicesTemplate() ? __('oriel.nav.psychologists') : ($page->isFaqTemplate() ? __('oriel.nav.faq') : ($page->meta_title ?: $page->title))))

@section('content')
  @if ($page->isAboutTemplate())
    @include('frontend.cms.pages.about')
  @elseif ($page->isFaqTemplate())
    @include('frontend.cms.pages.faq')
  @elseif ($page->isContactTemplate())
    @include('frontend.cms.pages.contact')
  @elseif ($page->isServicesTemplate())
    @include('frontend.cms.pages.services')
  @else
  @php
    $legal = [
        'terms-and-conditions' => __('oriel.footer.terms'),
        'cookie-policy' => __('oriel.footer.cookies'),
        'privacy-policy' => __('oriel.footer.privacy'),
        'gdpr-policy' => __('oriel.footer.gdpr'),
        'legal-notice' => __('oriel.footer.legal'),
    ];
    $isLegal = array_key_exists($page->slug, $legal);
  @endphp
  <main class="oriel-home oriel-legal">
    <section class="oriel-section">
      <div class="oriel-wrap oriel-legal__grid @unless($isLegal) oriel-legal__grid--solo @endunless">
        @if ($isLegal)
          <nav class="oriel-legal__nav" aria-label="{{ __('oriel.footer.legal') }}">
            @foreach ($legal as $slug => $label)
              <a href="{{ route('frontend.cms.pages.show', $slug) }}" @class(['is-on' => $page->slug === $slug])>{{ $label }}</a>
            @endforeach
          </nav>
        @endif
        <article class="oriel-legal__article">
          <p class="oriel-rates__crumb">
            <a href="{{ route('frontend.home') }}">{{ __('oriel.nav.welcome') }}</a>
            <span aria-hidden="true">/</span>
            {{ $isLegal ? ($legal[$page->slug] ?? $page->title) : $page->title }}
          </p>
          <h1>{{ $page->title }}</h1>
          @if ($page->meta_description)
            <p class="oriel-legal__lead">{{ $page->meta_description }}</p>
          @endif
          <div class="oriel-legal__body">{!! nl2br(e($page->content)) !!}</div>
        </article>
      </div>
    </section>
  </main>

  {{-- Previous generic CMS page layout
  <section class="fe-page-hero">
    ...
  </section>
  --}}
  @endif
@endsection
