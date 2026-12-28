@extends('frontend.layouts.dashboard')

@section('title', __('frontend.dashboard.quick_psychologists'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('frontendassets/css/oriel.css') }}?v={{ filemtime(public_path('frontendassets/css/oriel.css')) }}">
@endpush

@section('content')
  @include('frontend.partials.directory-listing-page', [
      'copy' => $copy,
      'cards' => $cards,
      'showJoin' => false,
      'inDashboard' => true,
      'profileUrl' => function (array $profile) {
          return route('frontend.patient.psychologists.show', $profile['uuid']);
      },
  ])
@endsection
