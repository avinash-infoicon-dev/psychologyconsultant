@extends('backend.layouts.app')
@section('title', __('backend.cms.pages.join_edit'))
@section('page_title', __('backend.cms.pages.join_edit'))
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('admin.cms.pages.index') }}">{{ __('backend.menu.cms_pages') }}</a></li>
  <li class="breadcrumb-item active">{{ __('backend.menu.cms_join') }}</li>
@endsection

@push('styles')
  @include('backend.partials._admin-modern-styles')
@endpush

@section('content')
  @php
    $activeLocale = in_array(app()->getLocale(), $locales, true) ? app()->getLocale() : ($locales[0] ?? 'en');
  @endphp
  <div class="adm">
   <div class="adm__card">
    <form action="{{ route('admin.cms.join.update') }}" method="post" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="adm__card-head"><h2 class="adm__card-title"><i class="bi bi-person-plus" aria-hidden="true"></i>{{ __('backend.menu.cms_join') }}</h2></div>
      <div class="adm__card-body adm-form">
        <p class="text-muted">{{ __('backend.cms.pages.join_help') }}</p>
        <ul class="nav nav-tabs" role="tablist">
          @foreach ($locales as $locale)
            <li class="nav-item" role="presentation">
              <button class="nav-link @if($locale === $activeLocale) active @endif" type="button" role="tab"
                data-bs-toggle="tab" data-bs-target="#join-locale-{{ $locale }}">
                {{ \App\Support\Locales::label($locale) }}
              </button>
            </li>
          @endforeach
        </ul>
        <div class="tab-content border border-top-0 p-3">
          @foreach ($locales as $locale)
            @php($tr = $page->translations->firstWhere('locale', $locale))
            <div class="tab-pane @if($locale === $activeLocale) show active @endif" id="join-locale-{{ $locale }}" role="tabpanel">
              @include('backend.cms.pages._join_layout', ['locale' => $locale, 'tr' => $tr, 'includePageFields' => true])
            </div>
          @endforeach
        </div>
      </div>
      <div class="adm__card-foot">
        <button type="submit" class="adm__btn adm__btn--primary"><i class="bi bi-check-lg" aria-hidden="true"></i>{{ __('backend.save') }}</button>
      </div>
    </form>
   </div>
  </div>
@endsection
