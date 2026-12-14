@php
  $layout = old("translations.$locale.layout", $tr?->layout ?? []);
  $layout = is_array($layout) ? $layout : [];
  $includePageFields = $includePageFields ?? false;
  $sections = \App\Support\CmsDirectoryDefaults::sections();
  $defaults = \App\Support\CmsDirectoryDefaults::layout($locale);
  $storedHero = $layout['directory_hero'] ?? null;
  $heroPreview = \App\Support\PublicMedia::url(is_string($storedHero) ? $storedHero : null)
      ?: asset('frontendassets/assets/img/oriel/directory-hero.jpg');
  $heroUploaded = is_string($storedHero) && str_starts_with($storedHero, 'cms/pages/');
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

  <h6 class="mb-1">{{ __('backend.cms.pages.services_layout') }}</h6>
  <p class="form-text mt-0 mb-3">{{ __('backend.cms.pages.services_layout_help') }}</p>

  @foreach ($sections as $section => $fields)
    <div class="border rounded p-3 bg-body mb-3">
      <h6 class="mb-3">{{ \App\Support\CmsDirectoryDefaults::sectionLabel($section) }}</h6>
      @if ($section === 'hero')
        <div class="mb-3">
          <label class="form-label">{{ \App\Support\CmsDirectoryDefaults::label('directory_hero') }}</label>
          <input type="file" name="translations[{{ $locale }}][directory_hero]" class="form-control" accept="image/jpeg,image/png,image/webp">
          <img src="{{ $heroPreview }}" alt="" class="mt-2" style="max-width:100%;height:90px;object-fit:cover;">
          @if ($heroUploaded)
            <div class="form-check mt-1">
              <input class="form-check-input" type="checkbox" name="translations[{{ $locale }}][remove_directory_hero]" value="1" id="remove_directory_hero_{{ $locale }}">
              <label class="form-check-label" for="remove_directory_hero_{{ $locale }}">{{ __('backend.cms.pages.remove_image') }}</label>
            </div>
          @endif
        </div>
      @endif
      <div class="row">
        @foreach ($fields as $field)
          @php($value = array_key_exists($field, $layout) ? $layout[$field] : ($defaults[$field] ?? ''))
          <div class="col-md-6 mb-3">
            <label class="form-label">{{ \App\Support\CmsDirectoryDefaults::label($field) }}</label>
            @if (\App\Support\CmsDirectoryDefaults::isLong($field))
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
