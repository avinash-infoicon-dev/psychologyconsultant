@php
  $layout = old("translations.$locale.layout", $tr?->layout ?? []);
  $layout = is_array($layout) ? $layout : [];
  $layoutUrl = function (string $key, ?string $defaultFile = null) use ($layout) {
      return \App\Support\PublicMedia::url($layout[$key] ?? null)
          ?: ($defaultFile ? \App\Support\PublicMedia::url(\App\Support\PublicMedia::aboutDefault($defaultFile)) : null);
  };
  $isUploaded = function (string $key) use ($layout) {
      $path = $layout[$key] ?? null;

      return is_string($path) && str_starts_with($path, 'cms/pages/');
  };
@endphp
<div class="border rounded p-3 bg-body-tertiary mt-3">
  <h6 class="mb-3">{{ __('backend.cms.pages.faq_layout') }}</h6>
  <p class="form-text mt-0">{{ __('backend.cms.pages.faq_layout_help') }}</p>
  @permission('cms.faqs.view')
    <p class="mb-3">
      <a href="{{ route('admin.cms.faqs.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('backend.cms.faqs.manage') }}</a>
    </p>
  @endpermission
  <p class="form-text">{{ __('backend.cms.pages.faq_page_note') }}</p>
  <div class="row">
    @foreach ([
      'faqpage_crumb' => 'oriel.nav.faq',
      'faqpage_title' => 'oriel.faq.title',
      'faqpage_text' => 'oriel.faq.text',
      'faqpage_exchange' => 'oriel.hero.exchange',
      'faqpage_rates' => 'oriel.hero.rates',
      'faqpage_aside_kicker' => 'oriel.faq_page.aside_kicker',
      'faqpage_aside_title' => 'oriel.faq_page.aside_title',
      'faqpage_aside_text' => 'oriel.faq_page.aside_text',
      'faqpage_aside_link' => 'oriel.faq_page.aside_link',
      'faqpage_cta_title' => 'oriel.faq_page.cta_title',
      'faqpage_cta_text' => 'oriel.faq_page.cta_text',
      'faqpage_cta_button' => 'oriel.speak.button',
    ] as $field => $transKey)
      @php
        $fallback = trans($transKey, [], $locale);
        $fallback = is_string($fallback) && $fallback !== $transKey ? $fallback : '';
        $value = array_key_exists($field, $layout) ? $layout[$field] : $fallback;
      @endphp
      <div class="col-md-6 mb-3">
        <label class="form-label">{{ str_replace('_', ' ', $field) }}</label>
        @if (str_ends_with($field, '_text'))
          <textarea name="translations[{{ $locale }}][layout][{{ $field }}]" class="form-control" rows="3">{{ $value }}</textarea>
        @else
          <input type="text" name="translations[{{ $locale }}][layout][{{ $field }}]" class="form-control" value="{{ $value }}">
        @endif
      </div>
    @endforeach
  </div>
  <div class="mb-3">
    <label class="form-label">{{ __('backend.cms.pages.hero_subtitle') }}</label>
    <input type="text" name="translations[{{ $locale }}][layout][hero_subtitle]" class="form-control" value="{{ $layout['hero_subtitle'] ?? '' }}">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ __('backend.cms.pages.faq_subtitle') }}</label>
    <input type="text" name="translations[{{ $locale }}][layout][faq_subtitle]" class="form-control" value="{{ $layout['faq_subtitle'] ?? '' }}">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ __('backend.cms.pages.faq_title') }}</label>
    <textarea name="translations[{{ $locale }}][layout][faq_title]" class="form-control" rows="2">{{ $layout['faq_title'] ?? '' }}</textarea>
  </div>
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">{{ __('backend.cms.pages.faq_button_text') }}</label>
      <input type="text" name="translations[{{ $locale }}][layout][faq_button_text]" class="form-control" value="{{ $layout['faq_button_text'] ?? '' }}">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">{{ __('backend.cms.pages.faq_button_url') }}</label>
      <input type="text" name="translations[{{ $locale }}][layout][faq_button_url]" class="form-control" value="{{ $layout['faq_button_url'] ?? '' }}">
    </div>
  </div>
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">{{ __('backend.cms.pages.hero_background') }}</label>
      <input type="file" name="translations[{{ $locale }}][hero_background]" class="form-control" accept="image/jpeg,image/png,image/webp">
      @if ($layoutUrl('hero_background', 'hero-bg.webp'))
        <img src="{{ $layoutUrl('hero_background', 'hero-bg.webp') }}" alt="" class="mt-2" style="max-width:100%;height:70px;object-fit:cover;">
        @if ($isUploaded('hero_background'))
          <div class="form-check mt-1">
            <input class="form-check-input" type="checkbox" name="translations[{{ $locale }}][remove_hero_background]" value="1" id="remove_faq_hero_{{ $locale }}">
            <label class="form-check-label" for="remove_faq_hero_{{ $locale }}">{{ __('backend.cms.pages.remove_image') }}</label>
          </div>
        @endif
      @endif
    </div>
    {{--<div class="col-md-6 mb-3">
      <label class="form-label">{{ __('backend.cms.pages.cta_image') }}</label>
      <input type="file" name="translations[{{ $locale }}][cta_image]" class="form-control" accept="image/jpeg,image/png,image/webp">
      @if ($layoutUrl('cta_image', 'cta-thumb-1.webp'))
        <img src="{{ $layoutUrl('cta_image', 'cta-thumb-1.webp') }}" alt="" class="mt-2" style="max-width:100%;height:70px;object-fit:cover;">
        @if ($isUploaded('cta_image'))
          <div class="form-check mt-1">
            <input class="form-check-input" type="checkbox" name="translations[{{ $locale }}][remove_cta_image]" value="1" id="remove_faq_cta_{{ $locale }}">
            <label class="form-check-label" for="remove_faq_cta_{{ $locale }}">{{ __('backend.cms.pages.remove_image') }}</label>
          </div>
        @endif
      @endif
    </div>--}}
  </div>
  {{--<div class="mb-3">
    <label class="form-label">{{ __('backend.cms.pages.cta_subtitle') }}</label>
    <input type="text" name="translations[{{ $locale }}][layout][cta_subtitle]" class="form-control" value="{{ $layout['cta_subtitle'] ?? '' }}">
  </div>
  <div class="mb-3">
    <label class="form-label">{{ __('backend.cms.pages.cta_title') }}</label>
    <input type="text" name="translations[{{ $locale }}][layout][cta_title]" class="form-control" value="{{ $layout['cta_title'] ?? '' }}">
  </div>
  <div class="mb-0">
    <label class="form-label">{{ __('backend.cms.pages.cta_text') }}</label>
    <textarea name="translations[{{ $locale }}][layout][cta_text]" class="form-control" rows="2">{{ $layout['cta_text'] ?? '' }}</textarea>
  </div>--}}
</div>
