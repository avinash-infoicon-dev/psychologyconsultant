@php
  $layout = old("translations.$locale.layout", $tr?->layout ?? []);
  $layout = is_array($layout) ? $layout : [];
  $includePageFields = $includePageFields ?? false;
  $sections = \App\Support\CmsRatesDefaults::sections();
  $defaults = \App\Support\CmsRatesDefaults::orielLayout($locale);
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

  <h6 class="mb-1">{{ __('backend.cms.pages.rates_layout') }}</h6>
  <p class="form-text mt-0 mb-3">{{ __('backend.cms.pages.rates_layout_help') }}</p>

  @foreach ($sections as $section => $fields)
    <div class="border rounded p-3 bg-body mb-3">
      <h6 class="mb-3">{{ \App\Support\CmsRatesDefaults::sectionLabel($section) }}</h6>
      @if ($section === 'monthly')
        <p class="form-text">{{ __('backend.cms.pages.rates_prices_note') }}</p>
      @endif
      @if ($section === 'faq')
        <p class="form-text">{{ __('backend.cms.pages.rates_faq_note') }}
          @permission('cms.faqs.view')
            <a href="{{ route('admin.cms.faqs.index') }}">{{ __('backend.cms.faqs.manage') }}</a>
          @endpermission
        </p>
      @endif
      <div class="row">
        @foreach ($fields as $field)
          @php($value = array_key_exists($field, $layout) ? $layout[$field] : ($defaults[$field] ?? ''))
          <div class="col-md-6 mb-3">
            <label class="form-label">{{ \App\Support\CmsRatesDefaults::label($field) }}</label>
            @if (\App\Support\CmsRatesDefaults::isLong($field))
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
