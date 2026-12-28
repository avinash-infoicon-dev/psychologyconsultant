@php
  $inputId = $inputId ?? 'languages';
  $inputName = $inputName ?? 'languages';
  $selectId = $selectId ?? $inputId.'_pick';
  $value = $value ?? old($inputName, '');
  $required = $required ?? false;
  $inputClass = $inputClass ?? '';
  $placeholder = $placeholder ?? __('frontend.psych_profile.fields.languages_hint');
@endphp
<div class="oriel-lang-picker">
  <select id="{{ $selectId }}" data-language-pick="{{ $inputId }}" aria-label="{{ __('frontend.psych_profile.fields.languages_add') }}">
    <option value="">{{ __('frontend.psych_profile.fields.languages_add') }}</option>
    @foreach (\App\Support\SpokenLanguages::options() as $language)
      <option value="{{ $language }}">{{ $language }}</option>
    @endforeach
  </select>
  <input
    type="text"
    name="{{ $inputName }}"
    id="{{ $inputId }}"
    class="{{ $inputClass }}"
    value="{{ $value }}"
    placeholder="{{ $placeholder }}"
    @required($required)
  >
</div>
