@extends('frontend.layouts.dashboard')

@section('title', $profile['name'])
@section('page_title', $profile['name'])

@push('styles')
  <link rel="stylesheet" href="{{ asset('frontendassets/css/oriel.css') }}?v={{ filemtime(public_path('frontendassets/css/oriel.css')) }}">
@endpush

@section('content')
  @php
    $careStatus = $careStatus ?? \App\Support\PsychologistCareStatus::for($professional);
    $profileMode = $profileMode ?? 'full';
    $canMessage = $careStatus === \App\Support\PsychologistCareStatus::ACTIVE;
  @endphp

  @if ($careStatus !== \App\Support\PsychologistCareStatus::ACTIVE)
    <div class="fe-quota-block" style="margin-bottom:1rem;">
      <p class="mb-0">{{ __('frontend.chat.psychologist_unavailable') }}</p>
    </div>
  @endif

  @include('frontend.partials.directory-profile', [
      'profile' => $profile,
      'directory' => $copy,
      'backUrl' => route('frontend.patient.psychologists.index'),
      'accountLayout' => true,
      'cta' => view('frontend.patient.psychologists._cta', [
          'professional' => $professional,
          'relationship' => $relationship,
          'canMessage' => $canMessage,
          'copy' => $copy,
          'profile' => $profile,
      ])->render(),
  ])
@endsection
