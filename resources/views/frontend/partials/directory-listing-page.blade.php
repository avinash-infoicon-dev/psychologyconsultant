@php
    $copy = $copy ?? new \App\Support\DirectoryPageCopy($page ?? null);
    $cards = $cards ?? collect();
    $hero = $hero ?? $copy->image('directory_hero', 'frontendassets/assets/img/oriel/directory-hero.jpg');
    $showJoin = $showJoin ?? true;
    $inDashboard = $inDashboard ?? false;
@endphp
<main class="oriel-home oriel-psychs{{ $inDashboard ? ' oriel-psychs--dashboard' : '' }}">
    <section class="oriel-psychs__hero">
        <img class="oriel-psychs__scene" src="{{ $hero }}" alt="">
        <div class="oriel-wrap oriel-psychs__hero-grid">
            <div>
                <h1>{{ $copy->line('directory_title') }}</h1>
                <p>{{ $copy->line('directory_text') }}</p>
            </div>
        </div>
        <svg class="oriel-guide__wave" viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
            <path fill="#f6f3eb" d="M0 70C240 96 480 28 760 48C1040 68 1220 20 1440 40V100H0Z"/>
        </svg>
    </section>

    <section class="oriel-section oriel-section--tight">
        <div class="oriel-wrap">
            @include('frontend.partials.directory-listing', [
                'copy' => $copy,
                'cards' => $cards,
                'showJoin' => $showJoin,
                'profileUrl' => $profileUrl ?? null,
            ])
        </div>
    </section>
    @unless ($inDashboard)
    <svg class="oriel-psychs__wave" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true">
        <path fill="#14695a" d="M0 46C220 18 420 72 680 58C960 42 1160 8 1440 28V90H0Z"/>
    </svg>
    @endunless
</main>
