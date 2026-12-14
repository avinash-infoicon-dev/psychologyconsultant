@php
  $layout = old("translations.$locale.layout", $tr?->layout ?? []);
  $layout = is_array($layout) ? $layout : [];
  $includePageFields = $includePageFields ?? false;
  $sections = \App\Support\CmsHomeDefaults::sections();
  $defaults = \App\Support\CmsHomeDefaults::orielLayout($locale);
  $images = [
    'hero' => [[
      'key' => 'hero_image',
      'fallback' => asset('frontendassets/assets/img/oriel/hero-home.webp'),
    ]],
    'platform' => [
      [
        'key' => 'platform_patients_image',
        'fallback' => asset('frontendassets/assets/img/oriel/coffee.jpg'),
      ],
      [
        'key' => 'platform_pros_image',
        'fallback' => asset('frontendassets/assets/img/oriel/desk.jpg'),
      ],
    ],
  ];
@endphp
<div class="border rounded p-3 bg-body-secondary">
  @if ($includePageFields)
    <div class="mb-3">
      <label class="form-label" for="title_{{ $locale }}">{{ __('backend.cms.title') }}</label>
      <input type="text" name="translations[{{ $locale }}][title]" id="title_{{ $locale }}" class="form-control"
        value="{{ old("translations.$locale.title", $tr?->title) }}" required>
    </div>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label" for="meta_title_{{ $locale }}">{{ __('backend.cms.meta_title') }}</label>
        <input type="text" name="translations[{{ $locale }}][meta_title]" id="meta_title_{{ $locale }}" class="form-control"
          value="{{ old("translations.$locale.meta_title", $tr?->meta_title) }}">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label" for="meta_description_{{ $locale }}">{{ __('backend.cms.meta_description') }}</label>
        <textarea name="translations[{{ $locale }}][meta_description]" id="meta_description_{{ $locale }}" class="form-control" rows="2">{{ old("translations.$locale.meta_description", $tr?->meta_description) }}</textarea>
      </div>
    </div>
  @endif

  <h6 class="mb-1">{{ __('backend.cms.pages.home_layout') }}</h6>
  <p class="form-text mt-0 mb-3">{{ __('backend.cms.pages.home_layout_help') }}</p>

  @foreach ($sections as $section => $fields)
    <div class="border rounded p-3 bg-body mb-3">
      <h6 class="mb-3">{{ \App\Support\CmsHomeDefaults::sectionLabel($section) }}</h6>
      @if ($section === 'pricing')
        <p class="form-text">{{ __('backend.cms.pages.home_prices_note') }}</p>
      @endif
      @if ($section === 'faq')
        <p class="form-text">{{ __('backend.cms.pages.home_faq_note') }}
          @permission('cms.faqs.view')
            <a href="{{ route('admin.cms.faqs.index') }}">{{ __('backend.cms.faqs.manage') }}</a>
          @endpermission
        </p>
      @endif
      @foreach ($images[$section] ?? [] as $image)
        @php
          $stored = $layout[$image['key']] ?? null;
          $preview = \App\Support\PublicMedia::url(is_string($stored) ? $stored : null) ?: $image['fallback'];
          $uploaded = is_string($stored) && str_starts_with($stored, 'cms/pages/');
        @endphp
        <div class="mb-3">
          <label class="form-label">{{ \App\Support\CmsHomeDefaults::label($image['key']) }}</label>
          <input type="file" name="translations[{{ $locale }}][{{ $image['key'] }}]" class="form-control" accept="image/jpeg,image/png,image/webp">
          <img src="{{ $preview }}" alt="" class="mt-2" style="max-width:100%;height:90px;object-fit:cover;">
          @if ($uploaded)
            <div class="form-check mt-1">
              <input class="form-check-input" type="checkbox" name="translations[{{ $locale }}][remove_{{ $image['key'] }}]" value="1" id="remove_{{ $image['key'] }}_{{ $locale }}">
              <label class="form-check-label" for="remove_{{ $image['key'] }}_{{ $locale }}">{{ __('backend.cms.pages.remove_image') }}</label>
            </div>
          @endif
        </div>
      @endforeach
      <div class="row">
        @foreach ($fields as $field)
          @php($value = array_key_exists($field, $layout) ? $layout[$field] : ($defaults[$field] ?? ''))
          <div class="col-md-6 mb-3">
            <label class="form-label">{{ \App\Support\CmsHomeDefaults::label($field) }}</label>
            @if (\App\Support\CmsHomeDefaults::isLong($field))
              <textarea name="translations[{{ $locale }}][layout][{{ $field }}]" class="form-control" rows="3">{{ $value }}</textarea>
            @else
              <input type="text" name="translations[{{ $locale }}][layout][{{ $field }}]" class="form-control" value="{{ $value }}">
            @endif
          </div>
        @endforeach
      </div>
    </div>
  @endforeach
</div>
