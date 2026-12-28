@extends('frontend.layouts.guest')

@section('title', $profile['name'])

@section('content')
@php
    $directory = new \App\Support\DirectoryPageCopy(
        \App\Models\CmsPage::query()->where('slug', 'services')->with('translations')->first()
    );
@endphp
<main class="oriel-home oriel-profile">
    <section class="oriel-section oriel-section--tight">
        <div class="oriel-wrap">
            @include('frontend.partials.directory-profile', [
                'profile' => $profile,
                'directory' => $directory,
                'backUrl' => route('frontend.services'),
            ])
        </div>
    </section>
    <svg class="oriel-psychs__wave" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true">
        <path fill="#14695a" d="M0 46C220 18 420 72 680 58C960 42 1160 8 1440 28V90H0Z"/>
    </svg>
</main>
@endsection
