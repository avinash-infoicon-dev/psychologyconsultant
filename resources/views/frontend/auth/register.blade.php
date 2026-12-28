@php
  $site = app(\App\Services\Cms\CmsSiteSettingService::class)->current();
  $registerRole = old('role', request('role') === 'psychologist' ? 'psychologist' : 'patient');
@endphp
@extends('frontend.layouts.guest')

@section('title', $site->registerCopy('register_hero_title', __('frontend.nav.register')))

@section('content')
@if ($registerRole === 'psychologist')
<main class="oriel-home oriel-psych">
    <section class="oriel-psych__hero">
        <div class="oriel-wrap oriel-psych__hero-grid">
            <div>
                <p class="oriel-join__kicker">{{ $site->psychWizardCopy('kicker', __('oriel.psych_reg.kicker')) }}</p>
                <h1>
                    <span>{{ $site->psychWizardCopy('title_1', __('oriel.psych_reg.title_1')) }}</span>
                    <span>{{ $site->psychWizardCopy('title_2', __('oriel.psych_reg.title_2')) }}</span>
                </h1>
                <p>{{ $site->psychWizardCopy('text', __('oriel.psych_reg.text')) }}</p>
            </div>
            <img src="{{ asset('frontendassets/assets/img/oriel/psych-hero.jpg') }}" alt="">
        </div>
        <svg class="oriel-join__wave" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#f6f3eb" d="M0 50C260 86 540 18 860 40C1140 60 1280 18 1440 34V90H0Z"/>
        </svg>
    </section>
    <section class="oriel-section oriel-section--tight">
        <div class="oriel-wrap">
            @if ($errors->any())
              <div class="oriel-rates__notice" id="psychServerErrors">
                <ul>
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif
            @include('frontend.auth._psychologist-register')
        </div>
    </section>
</main>
@else
<main class="oriel-home oriel-login oriel-register">
    <section class="oriel-section">
        <div class="oriel-wrap oriel-login__grid">
            <aside class="oriel-login__aside">
                <p class="oriel-join__kicker">{{ __('frontend.nav.register') }}</p>
                <h1>{{ $site->registerCopy('register_heading', __('frontend.auth.register_title')) }}</h1>
                <p>{{ $site->registerCopy('register_intro', __('frontend.auth.register_subtitle')) }}</p>
                <ul class="oriel-login__points">
                    <li>{{ __('oriel.trust.confidential_title') }}</li>
                    <li>{{ __('oriel.trust.flexible_title') }}</li>
                    <li>{{ __('oriel.trust.verified_title') }}</li>
                </ul>
            </aside>

            <div class="oriel-login__card">
                <div class="oriel-register__roles">
                    <a class="is-on" href="{{ route('frontend.auth.register') }}">{{ __('frontend.auth.role_patient') }}</a>
                    <a href="{{ route('frontend.auth.register', ['role' => 'psychologist']) }}">{{ __('frontend.auth.role_psychologist') }}</a>
                </div>

                @if ($errors->any())
                    <div class="oriel-rates__notice">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        @if ($errors->has('email'))
                            <p><a href="{{ route('frontend.auth.login', ['email' => old('email')]) }}">{{ __('frontend.nav.login') }}</a></p>
                        @endif
                    </div>
                @endif

                <form method="post" action="{{ route('frontend.auth.register') }}" id="patientRegister">
                    @csrf
                    <input type="hidden" name="role" value="patient">
                    <div class="oriel-register__fields">
                        <div class="form-group" data-icon="user">
                            <label for="name">{{ __('frontend.auth.name') }}</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
                        </div>
                        <div class="form-group" data-icon="mail">
                            <label for="email">{{ __('frontend.auth.email') }}</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required>
                        </div>
                        <div class="form-group" data-icon="phone">
                            <label for="phone">{{ __('frontend.auth.phone') }}</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}">
                        </div>
                        <div class="form-group">
                            <label for="date_of_birth">{{ __('frontend.auth.date_of_birth') }}</label>
                            <input type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth') }}">
                        </div>
                        <div class="form-group oriel-pass" data-icon="lock">
                            <label for="password">{{ __('frontend.auth.password') }}</label>
                            <input type="password" name="password" id="password" required>
                            <button type="button" class="oriel-eye" aria-label="{{ __('oriel.psych_reg.show_password') }}"></button>
                        </div>
                        <div class="form-group oriel-pass" data-icon="lock">
                            <label for="password_confirmation">{{ __('frontend.auth.password_confirmation') }}</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" required>
                            <button type="button" class="oriel-eye" aria-label="{{ __('oriel.psych_reg.show_password') }}"></button>
                        </div>
                        <input type="hidden" name="country" value="CH">
                        <label class="oriel-login__check">
                            <input type="checkbox" name="resides_in_switzerland" value="1" @checked(old('resides_in_switzerland')) required>
                            {{ __('frontend.auth.resides_in_switzerland') }}
                        </label>
                    </div>
                    <div class="oriel-register__checks">
                        <label class="oriel-login__check">
                            <input type="checkbox" name="accept_terms" value="1" data-consent="terms" @checked(old('accept_terms')) required>
                            {{ __('frontend.auth.accept_terms') }}
                        </label>
                        <label class="oriel-login__check">
                            <input type="checkbox" name="accept_privacy_policy" value="1" data-consent="privacy" @checked(old('accept_privacy_policy')) required>
                            {{ __('frontend.auth.accept_privacy') }}
                        </label>
                    </div>
                    <button class="oriel-btn oriel-btn--solid oriel-btn--block" type="submit">
                        {{ __('frontend.auth.register_button') }}
                        <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </form>
                <p class="oriel-login__foot">
                    {{ __('frontend.auth.has_account') }}
                    <a href="{{ route('frontend.auth.login') }}">{{ __('frontend.nav.login') }}</a>
                </p>
            </div>
        </div>
    </section>
</main>
@endif
@endsection

@push('modals')
@include('frontend.auth._consent-modal')
@endpush

@push('scripts')
<script src="{{ asset('frontendassets/js/language-picker.js') }}"></script>
<script>
(function () {
  const modal = document.getElementById('orielConsentModal');
  const title = document.getElementById('orielConsentTitle');
  const body = document.getElementById('orielConsentBody');
  const accept = document.getElementById('orielConsentAccept');
  const sources = {
    terms: document.getElementById('orielConsentTerms'),
    privacy: document.getElementById('orielConsentPrivacy')
  };
  let pendingBox = null;

  function closeConsent() {
    if (!modal) return;
    modal.hidden = true;
    document.body.classList.remove('oriel-consent-open');
    pendingBox = null;
  }

  function openConsent(box) {
    const source = sources[box.getAttribute('data-consent')];
    if (!modal || !source || !title || !body) return;
    pendingBox = box;
    const heading = source.content.querySelector('h3');
    title.textContent = heading ? heading.textContent : '';
    body.innerHTML = source.innerHTML;
    const innerTitle = body.querySelector('h3');
    if (innerTitle) innerTitle.remove();
    modal.hidden = false;
    document.body.classList.add('oriel-consent-open');
    accept?.focus();
  }

  document.querySelectorAll('input[data-consent]').forEach((box) => {
    box.addEventListener('click', function (event) {
      if (box.checked) {
        event.preventDefault();
        box.checked = false;
        openConsent(box);
      }
    });
  });

  modal?.querySelectorAll('[data-consent-close]').forEach((el) => {
    el.addEventListener('click', closeConsent);
  });

  accept?.addEventListener('click', function () {
    if (pendingBox) pendingBox.checked = true;
    closeConsent();
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && modal && !modal.hidden) closeConsent();
  });

  document.querySelectorAll('.oriel-register .oriel-eye').forEach((button) => {
    button.addEventListener('click', function () {
      const input = button.parentElement.querySelector('input');
      if (!input) return;
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      button.classList.toggle('is-on', show);
    });
  });

  const form = document.getElementById('professionalRegister');
  if (!form) return;
  const panels = form.querySelectorAll('.reg-panel');
  const steps = form.querySelectorAll('.step');
  const prev = document.getElementById('psychPrevBtn');
  const next = document.getElementById('psychNextBtn');
  const draft = document.getElementById('psychDraftBtn');
  const submit = document.getElementById('psychSubmitBtn');
  const intent = document.getElementById('psych_intent');
  let current = 0;

  function show(n) {
    current = n;
    panels.forEach((p, i) => p.classList.toggle('active', i === n));
    steps.forEach((s, i) => {
      s.classList.toggle('active', i === n);
      s.classList.toggle('done', i < n);
    });
    prev.style.visibility = n === 0 ? 'hidden' : 'visible';
    const last = n === panels.length - 1;
    next.hidden = last;
    draft.hidden = !last;
    submit.hidden = !last;
    const panel = panels[n];
    const title = document.getElementById('psychStepTitle');
    const text = document.getElementById('psychStepText');
    const stepNo = document.querySelector('.oriel-psych__stepno');
    const aside = document.querySelector('.oriel-psych__aside');
    if (title && panel) title.textContent = panel.querySelector('.panel-title h3')?.textContent || '';
    if (text && panel) text.textContent = panel.querySelector('.panel-title p')?.textContent || '';
    if (stepNo) stepNo.textContent = stepNo.textContent.replace(/\d+/, String(n + 1));
    if (aside) aside.classList.toggle('is-first', n === 0);
  }

  const emailInput = form.querySelector('#psych_email');
  const emailHint = document.getElementById('psychEmailHint');
  const emailCheckUrl = form.dataset.emailCheck;
  const loginUrl = form.dataset.loginUrl;

  function setEmailHint(html) {
    if (!emailHint) return;
    emailHint.innerHTML = html || '';
    emailHint.hidden = !html;
  }

  function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, function (ch) {
      return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[ch];
    });
  }

  async function emailIsAvailable() {
    if (!emailInput || !emailCheckUrl) return true;
    const email = (emailInput.value || '').trim();
    if (!email) {
      setEmailHint(escapeHtml(@json(__('auth_api.validation.messages')['email.required'])));
      emailInput.focus();
      return false;
    }
    try {
      const url = emailCheckUrl + (emailCheckUrl.includes('?') ? '&' : '?') + 'email=' + encodeURIComponent(email);
      const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
      const data = await res.json();
      if (!res.ok) {
        const msg = (data.errors && data.errors.email && data.errors.email[0]) || data.message || '';
        setEmailHint(escapeHtml(msg));
        emailInput.focus();
        return false;
      }
      if (data.available === false) {
        const login = data.login_url || loginUrl || '';
        const label = data.login_label || @json(__('frontend.nav.login'));
        const href = login ? (login + (login.indexOf('?') >= 0 ? '&' : '?') + 'email=' + encodeURIComponent(email)) : '';
        setEmailHint(escapeHtml(data.message || '') + (href ? ' <a href="' + href + '">' + escapeHtml(label) + '</a>' : ''));
        emailInput.focus();
        return false;
      }
      setEmailHint('');
      return true;
    } catch (e) {
      return true;
    }
  }

  const glnInput = form.querySelector('#psych_gln');
  const glnHint = document.getElementById('psychGlnHint');
  const glnMessage = @json(__('auth_api.validation.messages')['license_number.digits']);
  const glnRequired = @json(__('auth_api.validation.messages')['license_number.required']);

  function setGlnHint(text) {
    if (!glnHint) return;
    glnHint.textContent = text || '';
    glnHint.hidden = !text;
  }

  function glnIsValid(requireValue) {
    if (!glnInput) return true;
    const value = (glnInput.value || '').replace(/\s+/g, '');
    glnInput.value = value;
    if (!value) {
      if (!requireValue) {
        setGlnHint('');
        return true;
      }
      setGlnHint(glnRequired);
      glnInput.focus();
      return false;
    }
    if (!/^\d{13}$/.test(value)) {
      setGlnHint(glnMessage);
      glnInput.focus();
      return false;
    }
    setGlnHint('');
    return true;
  }

  const docsInput = form.querySelector('#psych_documents');
  const docsHint = document.getElementById('psychDocsHint');
  const docsRequired = @json(__('frontend.auth.psych_wizard.documents_required'));
  const docsPdfOnly = @json(__('frontend.auth.psych_wizard.documents_pdf_only'));

  function setDocsHint(text) {
    if (!docsHint) return;
    docsHint.textContent = text || '';
    docsHint.hidden = !text;
  }

  function documentsAreValid(requireValue) {
    if (!docsInput) return true;
    const files = docsInput.files ? Array.from(docsInput.files) : [];
    if (!files.length) {
      if (!requireValue) {
        setDocsHint('');
        return true;
      }
      setDocsHint(docsRequired);
      docsInput.focus();
      return false;
    }
    const invalid = files.some((file) => {
      const name = (file.name || '').toLowerCase();
      return file.type !== 'application/pdf' && !name.endsWith('.pdf');
    });
    if (invalid) {
      setDocsHint(docsPdfOnly);
      docsInput.focus();
      return false;
    }
    setDocsHint('');
    return true;
  }

  const formHint = document.getElementById('psychFormHint');
  const languagesInput = form.querySelector('[name="languages"]');
  const termsBox = form.querySelector('[name="accept_terms"]');
  const privacyBox = form.querySelector('[name="accept_privacy_policy"]');
  const languagesRequired = @json(__('frontend.auth.psych_wizard.languages_required'));
  const educationRequired = @json(__('frontend.auth.psych_wizard.education_required'));
  const consentRequired = @json(__('frontend.auth.psych_wizard.consent_required'));
  const yearsInvalid = @json(__('frontend.auth.psych_wizard.years_invalid'));
  const yearsInput = form.querySelector('[name="years_experience"]');
  const yearsHint = document.getElementById('psychYearsHint');

  function setFormHint(text) {
    if (!formHint) return;
    formHint.textContent = text || '';
    formHint.hidden = !text;
    if (text) formHint.scrollIntoView({ block: 'center' });
  }

  function revealField(field, message) {
    if (!field) return;
    const panel = field.closest('.reg-panel');
    if (panel) {
      const index = Array.prototype.indexOf.call(panels, panel);
      if (index >= 0) show(index);
    }
    setFormHint(message || field.validationMessage || '');
    try { field.focus(); } catch (e) {}
  }

  function firstInvalidField() {
    return Array.from(form.elements).find((el) => el.willValidate && !el.disabled && !el.checkValidity());
  }

  function fieldErrorMessage(field) {
    if (field?.name === 'years_experience') return yearsInvalid;
    return field?.validationMessage || '';
  }

  function yearsAreValid() {
    if (!yearsInput) return true;
    if (yearsHint) {
      yearsHint.hidden = true;
      yearsHint.textContent = '';
    }
    if (yearsInput.checkValidity()) return true;
    if (yearsHint) {
      yearsHint.textContent = yearsInvalid;
      yearsHint.hidden = false;
    }
    revealField(yearsInput, yearsInvalid);
    return false;
  }

  function languagesAreValid(requireValue) {
    if (!languagesInput) return true;
    if ((languagesInput.value || '').trim()) return true;
    if (!requireValue) return true;
    revealField(languagesInput, languagesRequired);
    return false;
  }

  function educationIsValid(requireValue) {
    if (!requireValue) return true;
    const rows = Array.from(document.querySelectorAll('#educationList .repeat-card'));
    const complete = rows.find((card) => {
      const degree = (card.querySelector('[name*="[degree]"]')?.value || '').trim();
      const institution = (card.querySelector('[name*="[institution]"]')?.value || '').trim();
      return degree && institution;
    });
    if (complete) return true;
    const field = form.querySelector('[name="education[0][degree]"]') || rows[0];
    revealField(field, educationRequired);
    return false;
  }

  function consentIsValid(requireValue) {
    if (!requireValue) return true;
    if (termsBox?.checked && privacyBox?.checked) return true;
    revealField(termsBox?.checked ? privacyBox : termsBox, consentRequired);
    return false;
  }

  next.addEventListener('click', async function () {
    if (current === 0) {
      const ok = await emailIsAvailable();
      if (!ok) return;
      if (!glnIsValid(true)) return;
      if (!yearsAreValid()) return;
    }
    if (current === 1 && !documentsAreValid(true)) return;
    if (current < panels.length - 1) show(current + 1);
  });
  if (emailInput) {
    emailInput.addEventListener('blur', function () {
      if ((emailInput.value || '').trim()) {
        emailIsAvailable();
      }
    });
  }
  prev.addEventListener('click', function () {
    if (current > 0) show(current - 1);
  });
  draft.addEventListener('click', function () { intent.value = 'draft'; });
  submit.addEventListener('click', function () { intent.value = 'submit'; });
  form.addEventListener('invalid', function (event) {
    const field = event.target;
    const panel = field && field.closest ? field.closest('.reg-panel') : null;
    if (!panel) return;
    const index = Array.prototype.indexOf.call(panels, panel);
    if (index >= 0 && index !== current) show(index);
  }, true);
  form.addEventListener('submit', function (event) {
    const requireSubmit = intent.value === 'submit';
    setFormHint('');
    const invalidField = firstInvalidField();
    if (invalidField) {
      event.preventDefault();
      revealField(invalidField, fieldErrorMessage(invalidField));
      return;
    }
    if (!yearsAreValid()) {
      event.preventDefault();
      return;
    }
    if (!glnIsValid(requireSubmit)) {
      event.preventDefault();
      show(0);
      return;
    }
    if (requireSubmit && !languagesAreValid(true)) {
      event.preventDefault();
      return;
    }
    if (requireSubmit && !documentsAreValid(true)) {
      event.preventDefault();
      show(1);
      setFormHint(docsRequired);
      return;
    }
    if (requireSubmit && !educationIsValid(true)) {
      event.preventDefault();
      return;
    }
    if (requireSubmit && !consentIsValid(true)) {
      event.preventDefault();
      return;
    }
    form.querySelectorAll('input, select, textarea, button').forEach((el) => { el.disabled = false; });
  });

  const lists = {
    education: { list: 'educationList', tpl: 'tpl-education' },
    social: { list: 'socialList', tpl: 'tpl-social' }
  };
  form.querySelectorAll('[data-add-repeat]').forEach((btn) => {
    btn.addEventListener('click', function () {
      const cfg = lists[btn.getAttribute('data-add-repeat')];
      if (!cfg) return;
      const list = document.getElementById(cfg.list);
      const tpl = document.getElementById(cfg.tpl);
      if (!list || !tpl) return;
      const i = list.querySelectorAll('.repeat-card').length;
      list.insertAdjacentHTML('beforeend', tpl.innerHTML.replaceAll('__i__', String(i)));
    });
  });

  form.querySelectorAll('.oriel-eye').forEach((btn) => {
    btn.addEventListener('click', function () {
      const input = btn.parentElement.querySelector('input');
      if (!input) return;
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.classList.toggle('is-on', show);
    });
  });

  form.querySelectorAll('.oriel-upload__box input').forEach((input) => {
    input.addEventListener('change', function () {
      const name = input.parentElement.querySelector('.oriel-upload__name');
      if (!name) return;
      const files = input.files ? Array.from(input.files) : [];
      name.textContent = files.length ? files.map((file) => file.name).join(', ') : (name.dataset.empty || name.textContent);
    });
  });
  const bio = document.getElementById('psych_bio');
  const bioCount = document.getElementById('psychBioCount');
  if (bio && bioCount) {
    const paint = () => { bioCount.textContent = bio.value.length + ' / 1000'; };
    bio.addEventListener('input', paint);
    paint();
  }

  const errorKeys = (() => {
    try { return JSON.parse(form.dataset.errorKeys || '[]'); } catch (e) { return []; }
  })();
  const errorStep = errorKeys.some((key) => String(key).startsWith('documents')) ? 1
    : errorKeys.some((key) => String(key).startsWith('education')) ? 2
    : errorKeys.some((key) => String(key).startsWith('social')) ? 3
    : errorKeys.some((key) => key === 'accept_terms' || key === 'accept_privacy_policy') ? 4
    : 0;
  show(errorKeys.length ? errorStep : 0);
  if (errorKeys.length) {
    document.getElementById('psychServerErrors')?.scrollIntoView({ block: 'center' });
  }
  if (form.classList.contains('active') === false) {
    form.querySelectorAll('input, select, textarea, button').forEach((el) => { el.disabled = true; });
  }
})();
</script>
@endpush

{{--
Previous register layout (kept for reference):

@extends('frontend.layouts.guest', ['hideHeader' => true, 'hideFooter' => true])

@section('title', __('frontend.auth.register_title'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('frontendassets/css/auth.css') }}">
@endpush

@section('content')
  <div class="fe-auth-page">
    @include('frontend.partials.auth-brand-panel')

    <div class="fe-auth-panel">
      <div class="fe-auth-box">
        @include('frontend.partials.locale-switch')

        <h2>{{ __('frontend.auth.register_title') }}</h2>
        <!-- <p class="fe-subtitle">{{ __('frontend.auth.register_subtitle') }}</p> -->

        @if (session('error'))
          <div class="fe-alert fe-alert--error">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
          <div class="fe-alert fe-alert--error">
            <ul style="margin:0;padding-left:1.1rem;">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form method="post" action="{{ route('frontend.auth.register') }}">
          @csrf
          <input type="hidden" name="role" id="register_role" value="{{ old('role', 'patient') }}">

          <div class="fe-role-tabs">
            <button type="button" class="fe-role-tab @if(old('role', 'patient') === 'patient') active @endif" data-fe-role-tab="patient">
              {{ __('frontend.auth.role_patient') }}
            </button>
            <button type="button" class="fe-role-tab @if(old('role') === 'psychologist') active @endif" data-fe-role-tab="psychologist">
              {{ __('frontend.auth.role_psychologist') }}
            </button>
          </div>

          <div class="fe-form-group">
            <label for="name">{{ __('frontend.auth.name') }}</label>
            <input type="text" name="name" id="name" class="fe-input" value="{{ old('name') }}" required>
          </div>
          <div class="fe-form-group">
            <label for="email">{{ __('frontend.auth.email') }}</label>
            <input type="email" name="email" id="email" class="fe-input" value="{{ old('email') }}" required>
          </div>
          <div class="fe-form-group">
            <label for="phone">{{ __('frontend.auth.phone') }}</label>
            <input type="text" name="phone" id="phone" class="fe-input" value="{{ old('phone') }}">
          </div>
          <div class="fe-form-group">
            <label for="password">{{ __('frontend.auth.password') }}</label>
            <input type="password" name="password" id="password" class="fe-input" required>
          </div>
          <div class="fe-form-group">
            <label for="password_confirmation">{{ __('frontend.auth.password_confirmation') }}</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="fe-input" required>
          </div>

          <div class="fe-role-fields @if(old('role', 'patient') === 'patient') active @endif" data-fe-role-fields="patient">
            <div class="fe-form-group">
              <label for="date_of_birth">{{ __('frontend.auth.date_of_birth') }}</label>
              <input type="date" name="date_of_birth" id="date_of_birth" class="fe-input" value="{{ old('date_of_birth') }}">
            </div>
            <div class="fe-form-group">
              <label for="country">{{ __('frontend.auth.country') }}</label>
              <select name="country" id="country" class="fe-select" required>
                ...
              </select>
            </div>
          </div>

          <label class="fe-check">
            <input type="checkbox" name="accept_terms" value="1" @checked(old('accept_terms')) required>
            <span>{{ __('frontend.auth.accept_terms') }}</span>
          </label>
          <label class="fe-check" style="margin-top:0.5rem;">
            <input type="checkbox" name="accept_privacy_policy" value="1" @checked(old('accept_privacy_policy')) required>
            <span>{{ __('frontend.auth.accept_privacy') }}</span>
          </label>

          <button type="submit" class="fe-btn fe-btn--primary fe-btn--block" style="margin-top:1rem;">
            {{ __('frontend.auth.register_button') }}
          </button>
        </form>

        <p class="fe-auth-footer">
          {{ __('frontend.auth.has_account') }}
          <a href="{{ route('frontend.auth.login') }}">{{ __('frontend.nav.login') }}</a>
        </p>
      </div>
    </div>
  </div>
@endsection
--}}
