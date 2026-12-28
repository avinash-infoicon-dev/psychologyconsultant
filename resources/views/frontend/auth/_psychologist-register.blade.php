@php
  $w = fn (string $key) => $site->psychWizardCopy($key, __('frontend.auth.psych_wizard.'.$key));
  $psychLine = fn (string $key) => $site->psychWizardCopy($key, __('oriel.psych_reg.'.$key));
  $f = fn (string $key) => __('frontend.psych_profile.fields.'.$key);
  $eduRows = old('education', [[]]);
  $socialRows = old('social', [[]]);
  $socialPlatforms = \App\Support\SocialPlatforms::options();
  $isPsych = ($registerRole ?? old('role')) === 'psychologist';
  $wizardSteps = [
      ['step' => 'step_1', 'title' => 'panel_1_title', 'text' => 'panel_1_text'],
      ['step' => 'step_6', 'title' => 'panel_6_title', 'text' => 'panel_6_text'],
      ['step' => 'step_2', 'title' => 'panel_2_title', 'text' => 'panel_2_text'],
      ['step' => 'step_4', 'title' => 'panel_4_title', 'text' => 'panel_4_text'],
      ['step' => 'step_consent', 'title' => 'panel_consent_title', 'text' => 'panel_consent_text'],
  ];
@endphp
<style>
  .form-group.spec-picker input[type="checkbox"] {
    width: auto !important;
    min-height: auto !important;
    padding: 0 !important;
  }
  .fe-field-hint {
    margin: 6px 0 0;
    font-size: 13px;
    line-height: 1.4;
    color: #c0392b;
  }
  .fe-field-hint a { color: inherit; font-weight: 600; }
</style>

<form class="reg-body fe-role-fields @if($isPsych) active @endif" id="professionalRegister" data-fe-role-form="psychologist"
      method="post" action="{{ route('frontend.auth.register') }}" enctype="multipart/form-data" novalidate
      data-email-check="{{ route('frontend.auth.register.email') }}"
      data-login-url="{{ route('frontend.auth.login') }}"
      data-error-keys='@json($errors->keys())'>
    @csrf
    <input type="hidden" name="role" value="psychologist">
    <input type="hidden" name="intent" id="psych_intent" value="{{ old('intent', 'draft') }}">
    <div id="psychFormHint" class="oriel-rates__notice" hidden></div>

    <div class="steps" id="regSteps">
        @foreach ($wizardSteps as $i => $wizardStep)
          <div class="step {{ $i === 0 ? 'active' : '' }}">
            <div class="step-num">{{ $i + 1 }}</div><span>{{ $w($wizardStep['step']) }}</span>
          </div>
        @endforeach
    </div>

    <div class="oriel-psych__layout">
        <aside class="oriel-psych__aside is-first">
            <p class="oriel-psych__stepno">{{ __('oriel.psych_reg.step', ['current' => 1, 'total' => 5]) }}</p>
            <h2 id="psychStepTitle">{{ $w('panel_1_title') }}</h2>
            <p id="psychStepText">{{ $psychLine('intro') }}</p>
            <ul class="oriel-psych__perks">
                <li class="is-user">{{ $psychLine('perk_1') }}</li>
                <li class="is-shield">{{ $psychLine('perk_2') }}</li>
                <li class="is-bolt">{{ $psychLine('perk_3') }}</li>
            </ul>
            <img src="{{ asset('frontendassets/assets/img/oriel/psych-aside.jpg') }}" alt="">
        </aside>
        <div class="oriel-psych__main">

    <div class="reg-panel active" data-reg-panel="0" data-step-title="{{ $w('panel_1_title') }}" data-step-text="{{ $w('panel_1_text') }}">
        <div class="panel-title">
            <h3>{{ $w('panel_1_title') }}</h3>
            <p>{{ $psychLine('intro') }}</p>
        </div>
        <div class="form-grid">
            <div class="form-group oriel-upload">
                <label>{{ $f('profile_image') }} <i>*</i></label>
                <label class="oriel-upload__box">
                    <input type="file" name="profile_photo" accept="image/jpeg,image/png" class="file-input">
                    <span class="oriel-upload__mark" aria-hidden="true"></span>
                    <span class="oriel-upload__btn">{{ $psychLine('file_choose') }}</span>
                    <span class="oriel-upload__name">{{ $psychLine('file_empty') }}</span>
                    <small>{{ $psychLine('file_hint') }}</small>
                </label>
            </div>
            <div class="form-group oriel-upload oriel-upload--cover">
                <label>{{ $f('cover_image') }}</label>
                <label class="oriel-upload__box">
                    <input type="file" name="cover_image" accept="image/jpeg,image/png" class="file-input">
                    <span class="oriel-upload__mark" aria-hidden="true"></span>
                    <span class="oriel-upload__btn">{{ $psychLine('file_choose') }}</span>
                    <span class="oriel-upload__name">{{ $psychLine('file_empty') }}</span>
                    <small>{{ $psychLine('file_hint_cover') }}</small>
                </label>
            </div>
            <div class="form-group" data-icon="user"><label>{{ $f('name') }} <i>*</i></label><input name="name" value="{{ old('name') }}" placeholder="{{ $psychLine('ph_name') }}"></div>
            <div class="form-group" data-icon="mail">
                <label>{{ __('frontend.auth.email') }} <i>*</i></label>
                <input type="email" name="email" id="psych_email" value="{{ old('email') }}" placeholder="{{ $psychLine('ph_email') }}">
                <p id="psychEmailHint" class="fe-field-hint" hidden></p>
            </div>
            <div class="form-group" data-icon="phone"><label>{{ __('frontend.auth.phone') }} <i>*</i></label><input name="phone" value="{{ old('phone') }}" placeholder="{{ $psychLine('ph_phone') }}"></div>
            <div class="form-group">
                <label>{{ $f('locale') }} <i>*</i></label>
                <select name="locale">
                    @foreach (\App\Support\Locales::codes() as $code)
                      <option value="{{ $code }}" @selected(old('locale', app()->getLocale()) === $code)>{{ \App\Support\Locales::label($code) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group oriel-pass" data-icon="lock">
                <label>{{ __('frontend.auth.password') }} <i>*</i></label>
                <input type="password" name="password" placeholder="{{ $psychLine('ph_password') }}">
                <button type="button" class="oriel-eye" aria-label="{{ $psychLine('show_password') }}"></button>
            </div>
            <div class="form-group oriel-pass" data-icon="lock">
                <label>{{ __('frontend.auth.password_confirmation') }} <i>*</i></label>
                <input type="password" name="password_confirmation" placeholder="{{ $psychLine('ph_password_confirm') }}">
                <button type="button" class="oriel-eye" aria-label="{{ $psychLine('show_password') }}"></button>
            </div>
            <div class="form-group" data-icon="badge"><label>{{ $f('title_label') }} <i>*</i></label><input name="title" value="{{ old('title') }}" placeholder="{{ $psychLine('ph_title') }}"></div>
            <div class="form-group" data-icon="user"><label>{{ $f('first_name') }} <i>*</i></label><input name="first_name" value="{{ old('first_name') }}" placeholder="{{ $psychLine('ph_first') }}"></div>
            <div class="form-group" data-icon="user"><label>{{ $f('last_name') }} <i>*</i></label><input name="last_name" value="{{ old('last_name') }}" placeholder="{{ $psychLine('ph_last') }}"></div>
            <div class="form-group">
                <label>{{ $f('gender') }}</label>
                <select name="gender">
                    <option value="">{{ __('frontend.auth.gender_placeholder') }}</option>
                    <option value="female" @selected(in_array(old('gender'), ['female', 'Female'], true))>{{ __('frontend.auth.gender_female') }}</option>
                    <option value="male" @selected(in_array(old('gender'), ['male', 'Male'], true))>{{ __('frontend.auth.gender_male') }}</option>
                    <option value="other" @selected(in_array(old('gender'), ['other', 'Other'], true))>{{ __('frontend.auth.gender_other') }}</option>
                </select>
            </div>
            <div class="form-group" data-icon="calendar"><label>{{ $f('date_of_birth') }} <i>*</i></label><input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"></div>
            <div class="form-group" data-icon="link"><label>{{ $f('website') }}</label><input type="text" inputmode="url" autocomplete="url" name="website" value="{{ old('website') }}" placeholder="{{ $psychLine('ph_website') }}"></div>
            <div class="form-group" data-icon="building"><label>{{ $f('organization') }}</label><input name="organization" value="{{ old('organization') }}" placeholder="{{ $psychLine('ph_org') }}"></div>
            <div class="form-group" data-icon="id">
                <label>{{ __('frontend.auth.license_number') }} <i>*</i></label>
                <input name="license_number" id="psych_gln" value="{{ old('license_number') }}" placeholder="{{ $psychLine('ph_license') }}" inputmode="numeric" maxlength="13" pattern="[0-9]{13}" autocomplete="off">
                <p id="psychGlnHint" class="fe-field-hint" hidden></p>
            </div>
            <div class="form-group" data-icon="calendar">
                <label>{{ $f('experience_years') }}</label>
                <input type="number" min="0" max="70" name="years_experience" value="{{ old('years_experience') }}" placeholder="{{ $psychLine('ph_years') }}">
                <p class="fe-field-hint" id="psychYearsHint" hidden></p>
                <small>{{ __('frontend.auth.psych_wizard.years_hint') }}</small>
            </div>
            <div class="form-group full">
                <label>{{ $f('languages') }} <i>*</i></label>
                @include('frontend.partials.language-picker', [
                    'inputId' => 'psych_languages',
                    'inputName' => 'languages',
                    'value' => old('languages'),
                    'placeholder' => $psychLine('ph_languages'),
                ])
            </div>
            <div class="form-group full" data-icon="pin"><label>{{ $f('address') }} <i>*</i></label><input name="address" value="{{ old('address') }}" placeholder="{{ $psychLine('ph_address') }}"></div>
            <div class="form-group full oriel-address">
                <div class="form-group"><label>{{ $f('city') }}</label><input name="city" value="{{ old('city') }}" placeholder="{{ $psychLine('ph_city') }}"></div>
                <div class="form-group"><label>{{ $f('state') }} <i>*</i></label><input name="state" value="{{ old('state') }}" placeholder="{{ $psychLine('ph_state') }}"></div>
                <div class="form-group"><label>{{ $f('country') }} <i>*</i></label><input name="country" value="{{ old('country', 'Suisse') }}"></div>
                <div class="form-group"><label>{{ $f('postal_code') }} <i>*</i></label><input name="postal_code" value="{{ old('postal_code') }}" placeholder="{{ $psychLine('ph_postal') }}"></div>
            </div>
            <div class="form-group full oriel-bio">
                <label>{{ $f('bio') }} <i>*</i></label>
                <textarea name="bio" id="psych_bio" maxlength="1000" placeholder="{{ $psychLine('ph_bio') }}">{{ old('bio') }}</textarea>
                <small id="psychBioCount">0 / 1000</small>
            </div>
            {{-- Legacy free-text specializations list:
            <div class="form-group full"><label>{{ $f('specializations') }}</label><textarea name="specializations_text">{{ old('specializations_text') }}</textarea></div>
            --}}
        </div>
    </div>

    <div class="reg-panel" data-reg-panel="1">
        <div class="panel-title"><h3>{{ $w('panel_6_title') }}</h3><p>{{ $w('panel_6_text') }}</p></div>
        <div class="form-group oriel-upload oriel-upload--docs">
            <label>{{ $w('documents_upload') }} <i>*</i></label>
            <label class="oriel-upload__box">
                <input type="file" name="documents[]" id="psych_documents" accept="application/pdf,.pdf" class="file-input" multiple>
                <span class="oriel-upload__mark" aria-hidden="true"></span>
                <span class="oriel-upload__btn">{{ $psychLine('file_choose') }}</span>
                <span class="oriel-upload__name" data-empty="{{ $psychLine('file_empty') }}">{{ $psychLine('file_empty') }}</span>
                <small>{{ $psychLine('file_hint_docs') }}</small>
            </label>
            <p id="psychDocsHint" class="fe-field-hint" hidden></p>
            @error('documents')
              <p class="fe-field-hint">{{ $message }}</p>
            @enderror
            @error('documents.*')
              <p class="fe-field-hint">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="reg-panel" data-reg-panel="2">
        <div class="panel-title"><h3>{{ $w('panel_2_title') }}</h3><p>{{ $w('panel_2_text') }}</p></div>
        <div id="educationList">
            @foreach ($eduRows as $i => $row)
              <div class="repeat-card">
                @if ($i > 0)<button type="button" class="remove-item" onclick="this.parentElement.remove()">{{ $w('btn_remove') }}</button>@endif
                <div class="form-grid">
                    <div class="form-group"><label>{{ $f('degree') }}</label><input name="education[{{ $i }}][degree]" value="{{ $row['degree'] ?? '' }}"></div>
                    <div class="form-group"><label>{{ $f('institution') }}</label><input name="education[{{ $i }}][institution]" value="{{ $row['institution'] ?? '' }}"></div>
                    <div class="form-group"><label>{{ $f('field_of_study') }}</label><input name="education[{{ $i }}][field_of_study]" value="{{ $row['field_of_study'] ?? '' }}"></div>
                    <div class="form-group"><label>{{ $f('year') }}</label><input type="number" name="education[{{ $i }}][year]" value="{{ $row['year'] ?? '' }}"></div>
                    <div class="form-group full"><label>{{ $f('description') }}</label><textarea name="education[{{ $i }}][description]">{{ $row['description'] ?? '' }}</textarea></div>
                </div>
              </div>
            @endforeach
        </div>
        <button type="button" class="add-btn" data-add-repeat="education">{{ $w('add_education') }}</button>
    </div>

    <div class="reg-panel" data-reg-panel="3">
        <div class="panel-title"><h3>{{ $w('panel_4_title') }}</h3><p>{{ $w('panel_4_text') }}</p></div>
        <div id="socialList">
            @foreach ($socialRows as $i => $row)
              <div class="repeat-card">
                @if ($i > 0)<button type="button" class="remove-item" onclick="this.parentElement.remove()">{{ $w('btn_remove') }}</button>@endif
                <div class="form-grid">
                    <div class="form-group"><label>{{ $f('platform') }}</label>
                      <select name="social[{{ $i }}][platform]">
                        <option value="">{{ $w('social_platform_placeholder') }}</option>
                        @foreach ($socialPlatforms as $value => $label)
                          <option value="{{ $value }}" @selected(($row['platform'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                      </select>
                    </div>
                    <div class="form-group"><label>{{ $f('url') }}</label><input type="text" inputmode="url" name="social[{{ $i }}][url]" value="{{ $row['url'] ?? '' }}" placeholder="https://"></div>
                </div>
              </div>
            @endforeach
        </div>
        <button type="button" class="add-btn" data-add-repeat="social">{{ $w('add_social') }}</button>
    </div>

    <div class="reg-panel" data-reg-panel="4">
        <div class="panel-title"><h3>{{ $w('panel_consent_title') }}</h3><p>{{ $w('panel_consent_text') }}</p></div>
        <div style="margin-top:8px;">
            <label class="fe-check">
                <input type="checkbox" name="accept_terms" value="1" data-consent="terms" @checked(old('accept_terms'))>
                <span>{{ __('frontend.auth.accept_terms') }}</span>
            </label>
            <label class="fe-check" style="margin-top:0.5rem;">
                <input type="checkbox" name="accept_privacy_policy" value="1" data-consent="privacy" @checked(old('accept_privacy_policy'))>
                <span>{{ __('frontend.auth.accept_privacy') }}</span>
            </label>
        </div>
    </div>

    <div class="reg-actions">
        <button type="button" class="reg-btn prev" id="psychPrevBtn">{{ $w('btn_previous') }}</button>
        <div class="d-flex gap-2 flex-wrap justify-content-end">
            <button type="button" class="reg-btn" id="psychNextBtn">{{ $w('btn_continue') }} <i class="fa-solid fa-arrow-right ms-2"></i></button>
            <button type="submit" class="reg-btn prev" id="psychDraftBtn" hidden>{{ $w('btn_save_draft') }}</button>
            <button type="submit" class="reg-btn" id="psychSubmitBtn" hidden>{{ $w('btn_submit_review') }}</button>
        </div>
    </div>
        </div>
    </div>
</form>

<template id="tpl-education">
  <div class="repeat-card"><button type="button" class="remove-item" onclick="this.parentElement.remove()">{{ $w('btn_remove') }}</button><div class="form-grid"><div class="form-group"><label>{{ $f('degree') }}</label><input name="education[__i__][degree]"></div><div class="form-group"><label>{{ $f('institution') }}</label><input name="education[__i__][institution]"></div><div class="form-group"><label>{{ $f('field_of_study') }}</label><input name="education[__i__][field_of_study]"></div><div class="form-group"><label>{{ $f('year') }}</label><input type="number" name="education[__i__][year]"></div><div class="form-group full"><label>{{ $f('description') }}</label><textarea name="education[__i__][description]"></textarea></div></div></div>
</template>
<template id="tpl-social">
  <div class="repeat-card"><button type="button" class="remove-item" onclick="this.parentElement.remove()">{{ $w('btn_remove') }}</button><div class="form-grid"><div class="form-group"><label>{{ $f('platform') }}</label><select name="social[__i__][platform]"><option value="">{{ $w('social_platform_placeholder') }}</option>@foreach ($socialPlatforms as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach</select></div><div class="form-group"><label>{{ $f('url') }}</label><input type="text" inputmode="url" name="social[__i__][url]" placeholder="https://"></div></div></div>
</template>
