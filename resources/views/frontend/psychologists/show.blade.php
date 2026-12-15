@extends('frontend.layouts.guest')

@section('title', $profile['name'])

@section('content')
@php
    $directory = new \App\Support\DirectoryPageCopy(
        \App\Models\CmsPage::query()->where('slug', 'services')->with('translations')->first()
    );
    $photo = ($profile['photo'] ?? '') === 'elise' ? 'elise.jpg' : 'thomas.jpg';
    $photoUrl = $profile['photo_url'] ?? asset('frontendassets/assets/img/oriel/'.$photo);
    $registerUrl = route('frontend.auth.register');
    $facts = array_filter([
        'approach' => $profile['approach'] ?? '',
        'path' => $profile['path'] ?? '',
        'drive' => $profile['drive'] ?? '',
    ]);
@endphp
<main class="oriel-home oriel-profile">
    <section class="oriel-section oriel-section--tight">
        <div class="oriel-wrap">
            <a class="oriel-profile__back" href="{{ route('frontend.services') }}">
                <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M13 8H3M7 4 3 8l4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                {{ $directory->line('directory_back') }}
            </a>

            <div class="oriel-profile__hero">
                <img src="{{ $photoUrl }}" alt="">
                <div>
                    <h1>{{ $profile['name'] }}</h1>
                    <p class="oriel-profile__role">{{ $profile['role'] }}</p>
                    <ul class="oriel-psychs__tags">
                        @foreach ($profile['tags'] as $tag)
                            <li>{{ $tag }}</li>
                        @endforeach
                    </ul>
                    <p class="oriel-profile__bio">{{ $profile['bio'] }}</p>
                    <div class="oriel-profile__meta">
                        <p>
                            <svg viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="8" r="5.2" fill="none" stroke="currentColor" stroke-width="1.3"/><path d="M2.8 8h10.4M8 2.8c1.6 1.6 2.4 3.3 2.4 5.2S9.6 11.6 8 13.2C6.4 11.6 5.6 9.9 5.6 8S6.4 4.4 8 2.8Z" fill="none" stroke="currentColor" stroke-width="1.2"/></svg>
                            {{ count($profile['languages']) > 1 ? $directory->line('directory_languages') : $directory->line('directory_language') }} : {{ implode(', ', $profile['languages']) }}
                        </p>
                        <p>
                            <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M8 1.8 13.2 3.8v3.8c0 3.2-2.1 5.2-5.2 6.4-3.1-1.2-5.2-3.2-5.2-6.4V3.8Z" fill="none" stroke="currentColor" stroke-width="1.3"/><path d="M5.4 8.1 7.1 9.8 10.7 6.2" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                            {{ $profile['verified'] }}
                        </p>
                    </div>
                </div>
            </div>

            @if ($facts !== [])
            <div class="oriel-profile__facts">
                <article>
                    <span aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 14.5c4.5-2 7.2-4.2 8.2-5.2C17.5 8 14.2 6.2 12 5.2 9.8 6.2 6.5 8 3.8 9.3 4.8 10.3 7.5 12.5 12 14.5Z" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M12 14.5c0 2.2-2.2 3.6-4.4 3.2" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    </span>
                    <div>
                        <h2>{{ $directory->line('directory_approach') }}</h2>
                        <p>{{ $profile['approach'] }}</p>
                    </div>
                </article>
                <article>
                    <span aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M2.8 10.2 12 6l9.2 4.2L12 14.4Z" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M7 12.2V16c0 1.2 2.2 2.4 5 2.4s5-1.2 5-2.4v-3.8" fill="none" stroke="currentColor" stroke-width="1.5"/><path d="M21.2 10.2V15" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    </span>
                    <div>
                        <h2>{{ $directory->line('directory_path') }}</h2>
                        <p>{{ $profile['path'] }}</p>
                    </div>
                </article>
                <article>
                    <span aria-hidden="true">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="9" r="3" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M6.2 18.4c.8-2.8 2.6-4.1 5.8-4.1s5 1.3 5.8 4.1" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M16.2 8.2c.7.5 1.6.6 2.4.2.6 1.5.2 2.6-.6 3.4" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>
                    </span>
                    <div>
                        <h2>{{ $directory->line('directory_drive') }}</h2>
                        <p>{{ $profile['drive'] }}</p>
                    </div>
                </article>
            </div>
            @endif

            <aside class="oriel-profile__cta">
                <span aria-hidden="true">
                    <svg viewBox="0 0 32 32"><circle cx="11" cy="12" r="3.2" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="21" cy="13" r="2.6" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M4.8 23.2c.8-3.2 3-4.8 6.2-4.8s5.4 1.6 6.2 4.8M18.2 18.8c2.4.2 4.2 1.4 5 3.8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                </span>
                <div>
                    <strong>{{ str_replace(':name', $profile['first'], $directory->line('directory_cta_title')) }}</strong>
                    <p>{{ $directory->line('directory_cta_text') }}</p>
                </div>
                <a class="oriel-btn oriel-btn--solid" href="{{ $registerUrl }}">
                    {{ $directory->line('directory_exchange') }}
                    <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </aside>
        </div>
    </section>
    <svg class="oriel-psychs__wave" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true">
        <path fill="#14695a" d="M0 46C220 18 420 72 680 58C960 42 1160 8 1440 28V90H0Z"/>
    </svg>
</main>
@endsection
