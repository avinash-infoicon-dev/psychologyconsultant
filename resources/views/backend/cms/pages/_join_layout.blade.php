@php
  $layout = old("translations.$locale.layout", $tr?->layout ?? []);
  $layout = is_array($layout) ? $layout : [];
  $includePageFields = $includePageFields ?? false;
  $sections = \App\Support\CmsJoinDefaults::sections();
  $defaults = \App\Support\CmsJoinDefaults::orielLayout($locale);
  $images = [
    'hero' => [[
      'key' => 'join_hero',
      'fallback' => asset('frontendassets/assets/img/oriel/join-hero.jpg'),
    ]],
    'origin' => [[
      'key' => 'join_origin',
      'fallback' => asset('frontendassets/assets/img/oriel/join-origin.jpg'),
    ]],
    'cta' => [[
      'key' => 'join_plant',
      'fallback' => asset('frontendassets/assets/img/oriel/join-plant.jpg'),
    ]],
  ];
@endphp
<div class="border rounded p-3 bg-body-secondary">
  @if ($includePageFields)
    <div class="mb-3">
      <label class="form-label" for="title_{{ $locale }}">{{ __('backend.cms.title') }}</label>
      <input type="text" name="translations[{{ $locale }}][title]" id="title_{{ $locale }}" class="form-control"
        value="{{ old("translations.$locale.title", $tr?->title) }}" required>
    </div>
  @endif

  <h6 class="mb-1">{{ __('backend.cms.pages.join_layout') }}</h6>
  <p class="form-text mt-0 mb-3">{{ __('backend.cms.pages.join_layout_help') }}</p>

  @foreach ($sections as $section => $fields)
    <div class="border rounded p-3 bg-body mb-3">
      <h6 class="mb-3">{{ \App\Support\CmsJoinDefaults::sectionLabel($section) }}</h6>
      @foreach ($images[$section] ?? [] as $image)
        @php
          $stored = $layout[$image['key']] ?? null;
          $preview = \App\Support\PublicMedia::url(is_string($stored) ? $stored : null) ?: $image['fallback'];
          $uploaded = is_string($stored) && str_starts_with($stored, 'cms/pages/');
        @endphp
        <div class="mb-3">
          <label class="form-label">{{ \App\Support\CmsJoinDefaults::label($image['key']) }}</label>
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
            <label class="form-label">{{ \App\Support\CmsJoinDefaults::label($field) }}</label>
            @if (\App\Support\CmsJoinDefaults::isLong($field))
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
