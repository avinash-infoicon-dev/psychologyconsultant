@php
    $copy = new \App\Support\DirectoryPageCopy($page ?? null);
    $cards = ($psychologists ?? collect())->map(function ($professional) {
        return \App\Support\DirectoryProfile::fromProfessional($professional);
    });
@endphp

@include('frontend.partials.directory-listing-page', [
    'copy' => $copy,
    'cards' => $cards,
    'showJoin' => true,
])
