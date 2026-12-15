@php
  $layout = old("translations.$locale.layout", $tr?->layout ?? []);
  $layout = is_array($layout) ? $layout : [];
  $sections = \App\Support\CmsChromeDefaults::sections();
  $defaults = \App\Support\CmsChromeDefaults::orielLayout($locale);
@endphp
<div class="border rounded p-3 bg-body-secondary">
  <div class="mb-3">
    <label class="form-label" for="title_{{ $locale }}">{{ __('backend.cms.title') }}</label>
    <input type="text" name="translations[{{ $locale }}][title]" id="title_{{ $locale }}" class="form-control"
      value="{{ old("translations.$locale.title", $tr?->title) }}" required>
  </div>
  <h6 class="mb-1">{{ __('backend.cms.pages.chrome_layout') }}</h6>
  <p class="form-text mt-0 mb-3">{{ __('backend.cms.pages.chrome_layout_help') }}</p>
  @foreach ($sections as $section => $fields)
    <div class="border rounded p-3 bg-body mb-3">
      <h6 class="mb-3">{{ \App\Support\CmsChromeDefaults::sectionLabel($section) }}</h6>
      <div class="row">
        @foreach ($fields as $field)
          @php($value = array_key_exists($field, $layout) ? $layout[$field] : ($defaults[$field] ?? ''))
          <div class="col-md-6 mb-3">
            <label class="form-label">{{ \App\Support\CmsChromeDefaults::label($field) }}</label>
            @if (\App\Support\CmsChromeDefaults::isLong($field))
              <textarea name="translations[{{ $locale }}][layout][{{ $field }}]" class="form-control" rows="2">{{ $value }}</textarea>
            @else
              <input type="text" name="translations[{{ $locale }}][layout][{{ $field }}]" class="form-control" value="{{ $value }}">
            @endif
          </div>
        @endforeach
      </div>
    </div>
  @endforeach
</div>
