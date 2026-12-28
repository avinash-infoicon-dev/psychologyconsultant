@extends('frontend.layouts.dashboard')

@section('title', __('frontend.subscription.title'))
@section('page_title', __('frontend.subscription.title'))

@push('styles')
  <link rel="stylesheet" href="{{ asset('frontendassets/css/oriel.css') }}?v={{ filemtime(public_path('frontendassets/css/oriel.css')) }}">
@endpush

@section('content')
  @if ($quotaExceeded)
    <div class="fe-alert fe-alert--warning">{{ __('frontend.subscription.quota_exceeded_banner') }}</div>
  @endif

  @php
    $activePlanId = $activeSubscription?->plan_id;
    $patientPlanUrl = function (?int $id) use ($activeSubscription, $quotaExceeded, $ratesPlans, $plans) {
        if (! $id) {
            return route('frontend.patient.subscription.index');
        }
        $plan = ($ratesPlans ?? $plans)->firstWhere('id', $id);
        $intent = $plan?->isPerExchange()
            ? 'addon'
            : ($activeSubscription ? 'change' : 'subscribe');

        return route('frontend.patient.subscription.checkout', array_filter([
            'plan' => $id,
            'intent' => $intent,
            'reason' => $quotaExceeded ? 'quota' : ($activeSubscription && $intent === 'change' ? 'change' : null),
            'return' => request('return'),
        ]));
    };
    $extraId = $copy->extraPlanId();
  @endphp

  @include('frontend.partials.rates-catalogue', [
      'copy' => $copy,
      'plans' => $ratesPlans ?? $plans,
      'planUrl' => $patientPlanUrl,
      'showOnce' => ! $activeSubscription,
      'currentPlanId' => $activePlanId,
      'extraBuyUrl' => $activeSubscription && $extraId ? $patientPlanUrl($extraId) : null,
      'accountLayout' => true,
  ])
@endsection
