@extends('frontend.layouts.dashboard')

@section('title', __('profile_api.web.title'))
@section('page_title', __('profile_api.web.title'))

@section('content')
  @php
    $genderValue = strtolower((string) old('gender', $patient->gender));
    $genderValue = match ($genderValue) {
        'male', 'homme', 'männlich', 'uomo' => 'male',
        'female', 'femme', 'weiblich', 'donna' => 'female',
        'other', 'autre', 'andere', 'altro' => 'other',
        default => $genderValue,
    };
  @endphp
  <div class="fe-cms-card patient-surface">
    <form action="{{ route('frontend.patient.profile.update') }}" method="post" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="fe-profile-media-row">
        <div class="fe-form-group">
          <label for="avatar_image">{{ __('profile_api.web.photo') }}</label>
          <div class="fe-profile-media-preview">
            <img src="{{ $patient->user->avatar_url }}" alt="{{ $patient->user->name }}">
          </div>
          <input type="file" name="avatar_image" id="avatar_image" class="fe-input"
            accept="image/jpeg,image/png,image/webp">
          <small class="fe-muted">{{ __('profile_api.web.photo_hint') }}</small>
        </div>
      </div>

      <div class="fe-form-grid">
        <div class="fe-form-group">
          <label for="name">{{ __('profile_api.validation.attributes.name') }}</label>
          <input type="text" name="name" id="name" class="fe-input" value="{{ old('name', $patient->user->name) }}" required>
        </div>
        <div class="fe-form-group">
          <label for="email">{{ __('auth_api.validation.attributes.email') }}</label>
          <input type="email" id="email" class="fe-input" value="{{ $patient->user->email }}" disabled>
        </div>
        <div class="fe-form-group">
          <label for="phone">{{ __('profile_api.validation.attributes.phone') }}</label>
          <input type="text" name="phone" id="phone" class="fe-input" value="{{ old('phone', $patient->user->phone) }}">
        </div>
        <div class="fe-form-group">
          <label for="locale">{{ __('profile_api.validation.attributes.locale') }}</label>
          <select name="locale" id="locale" class="fe-select">
            @include('frontend.partials.locale-options', ['selected' => old('locale', $patient->user->locale)])
          </select>
        </div>
        <div class="fe-form-group">
          <label for="date_of_birth">{{ __('profile_api.validation.attributes.date_of_birth') }}</label>
          <input type="date" name="date_of_birth" id="date_of_birth" class="fe-input"
            value="{{ old('date_of_birth', $patient->date_of_birth?->format('Y-m-d')) }}">
        </div>
        <div class="fe-form-group">
          <label for="gender">{{ __('profile_api.validation.attributes.gender') }}</label>
          <select name="gender" id="gender" class="fe-select">
            <option value="">{{ __('frontend.auth.gender_placeholder') }}</option>
            <option value="male" @selected($genderValue === 'male')>{{ __('frontend.auth.gender_male') }}</option>
            <option value="female" @selected($genderValue === 'female')>{{ __('frontend.auth.gender_female') }}</option>
            <option value="other" @selected($genderValue === 'other')>{{ __('frontend.auth.gender_other') }}</option>
          </select>
        </div>
        <div class="fe-form-group">
          <label for="address">{{ __('profile_api.validation.attributes.address') }}</label>
          <input type="text" name="address" id="address" class="fe-input" value="{{ old('address', $patient->address) }}">
        </div>
        <div class="fe-form-group">
          <label for="postal_code">{{ __('profile_api.validation.attributes.postal_code') }}</label>
          <input type="text" name="postal_code" id="postal_code" class="fe-input" maxlength="20"
            value="{{ old('postal_code', $patient->postal_code) }}">
        </div>
        <div class="fe-form-group">
          <label for="city">{{ __('profile_api.validation.attributes.city') }}</label>
          <input type="text" name="city" id="city" class="fe-input" value="{{ old('city', $patient->city) }}">
        </div>
      </div>

      <div class="fe-form-actions">
        <button type="submit" class="fe-btn fe-btn--primary">{{ __('profile_api.web.save') }}</button>
      </div>
    </form>
  </div>
@endsection
