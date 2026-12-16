@php
    $copy = new \App\Support\DirectoryPageCopy($page ?? null);
    $cards = ($psychologists ?? collect())->map(function ($professional) {
        return array_merge(
            \App\Support\DirectoryProfile::fromProfessional($professional),
            ['slug' => (string) $professional->slug]
        );
    });
    $formatLabels = [
        'written' => $copy->line('directory_written'),
        'audio' => $copy->line('directory_audio'),
        'video' => $copy->line('directory_video'),
    ];
    $tags = $cards->flatMap(fn ($card) => array_slice($card['tags'], 0, 3))->unique()->values();
    $languages = $cards->flatMap(fn ($card) => collect($card['language_codes'])->map(fn ($code, $index) => [
        'code' => $code,
        'label' => $card['languages'][$index] ?? $code,
    ]))->unique('code')->values();
    $formatsInUse = $cards->flatMap(fn ($card) => $card['formats'])->unique()->values();
    $hero = $copy->image('directory_hero', 'frontendassets/assets/img/oriel/directory-hero.jpg');
@endphp

<main class="oriel-home oriel-psychs">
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
            <div class="oriel-psychs__filters" data-directory>
                <button type="button" class="oriel-psychs__all is-on" data-clear>
                    <svg viewBox="0 0 16 16" aria-hidden="true"><rect x="2.2" y="2.2" width="4.6" height="4.6" rx="1" fill="none" stroke="currentColor" stroke-width="1.3"/><rect x="9.2" y="2.2" width="4.6" height="4.6" rx="1" fill="none" stroke="currentColor" stroke-width="1.3"/><rect x="2.2" y="9.2" width="4.6" height="4.6" rx="1" fill="none" stroke="currentColor" stroke-width="1.3"/><rect x="9.2" y="9.2" width="4.6" height="4.6" rx="1" fill="none" stroke="currentColor" stroke-width="1.3"/></svg>
                    <span data-count-label>{{ $copy->line('directory_all') }} (<span data-count>{{ $cards->count() }}</span>)</span>
                </button>

                <div class="oriel-psychs__drop">
                    <button type="button" aria-expanded="false" data-filter="tag">
                        <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3.2 8.2 6.4 11.4 12.8 4.6" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span data-filter-label>{{ $copy->line('directory_support') }}</span>
                        <svg class="oriel-psychs__chev" viewBox="0 0 16 16" aria-hidden="true"><path d="M4 6.2 8 10.2 12 6.2" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    </button>
                    <div class="oriel-psychs__menu" hidden>
                        @foreach ($tags as $tag)
                            <button type="button" data-value="{{ $tag }}">{{ $tag }}</button>
                        @endforeach
                    </div>
                </div>

                @if ($formatsInUse->isNotEmpty())
                <div class="oriel-psychs__drop">
                    <button type="button" aria-expanded="false" data-filter="format">
                        <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 4.2h7.2a2 2 0 0 1 2 2V11a1.2 1.2 0 0 1-1.2 1.2H5.2L3 13.6Z" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/></svg>
                        <span data-filter-label>{{ $copy->line('directory_formats') }}</span>
                        <svg class="oriel-psychs__chev" viewBox="0 0 16 16" aria-hidden="true"><path d="M4 6.2 8 10.2 12 6.2" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    </button>
                    <div class="oriel-psychs__menu" hidden>
                        @foreach ($formatsInUse as $key)
                            <button type="button" data-value="{{ $key }}">{{ $formatLabels[$key] ?? $key }}</button>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="oriel-psychs__drop">
                    <button type="button" aria-expanded="false" data-filter="language">
                        <svg viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="8" r="5.2" fill="none" stroke="currentColor" stroke-width="1.3"/><path d="M2.8 8h10.4M8 2.8c1.6 1.6 2.4 3.3 2.4 5.2S9.6 11.6 8 13.2C6.4 11.6 5.6 9.9 5.6 8S6.4 4.4 8 2.8Z" fill="none" stroke="currentColor" stroke-width="1.2"/></svg>
                        <span data-filter-label>{{ $copy->line('directory_language') }}</span>
                        <svg class="oriel-psychs__chev" viewBox="0 0 16 16" aria-hidden="true"><path d="M4 6.2 8 10.2 12 6.2" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    </button>
                    <div class="oriel-psychs__menu" hidden>
                        @foreach ($languages as $language)
                            <button type="button" data-value="{{ $language['code'] }}">{{ $language['label'] }}</button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="oriel-psychs__grid">
                @foreach ($cards as $profile)
                    @php
                        $cardTags = array_slice($profile['tags'], 0, 3);
                    @endphp
                    <article class="oriel-psychs__card"
                        data-tags="{{ implode('|', $cardTags) }}"
                        data-formats="{{ implode('|', $profile['formats']) }}"
                        data-languages="{{ implode('|', $profile['language_codes']) }}">
                        <img src="{{ $profile['photo_url'] }}" alt="">
                        <div>
                            <h2>{{ $profile['name'] }}</h2>
                            <p class="oriel-psychs__role">{{ $profile['role'] }}</p>
                            <ul class="oriel-psychs__tags">
                                @foreach ($cardTags as $tag)
                                    <li>{{ $tag }}</li>
                                @endforeach
                            </ul>
                            @if ($profile['formats'] !== [])
                            <ul class="oriel-psychs__formats">
                                @foreach ($profile['formats'] as $format)
                                    <li>
                                        @if ($format === 'written')
                                            <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 4.2h7.2a2 2 0 0 1 2 2V11a1.2 1.2 0 0 1-1.2 1.2H5.2L3 13.6Z" fill="none" stroke="currentColor" stroke-width="1.3"/></svg>
                                        @elseif ($format === 'audio')
                                            <svg viewBox="0 0 16 16" aria-hidden="true"><rect x="6.2" y="2.4" width="3.6" height="6.4" rx="1.8" fill="none" stroke="currentColor" stroke-width="1.3"/><path d="M4.2 7.2a3.8 3.8 0 0 0 7.6 0M8 11v2.2" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                                        @else
                                            <svg viewBox="0 0 16 16" aria-hidden="true"><rect x="2.2" y="3.4" width="8.2" height="6.6" rx="1.2" fill="none" stroke="currentColor" stroke-width="1.3"/><path d="M10.4 6.2 13.8 4.4v6.4L10.4 8.8" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/></svg>
                                        @endif
                                        {{ $formatLabels[$format] }}
                                    </li>
                                @endforeach
                            </ul>
                            @endif
                            @if ($profile['languages'] !== [])
                            <p class="oriel-psychs__lang">
                                <svg viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="8" r="5.2" fill="none" stroke="currentColor" stroke-width="1.3"/><path d="M2.8 8h10.4M8 2.8c1.6 1.6 2.4 3.3 2.4 5.2S9.6 11.6 8 13.2C6.4 11.6 5.6 9.9 5.6 8S6.4 4.4 8 2.8Z" fill="none" stroke="currentColor" stroke-width="1.2"/></svg>
                                {{ count($profile['languages']) > 1 ? $copy->line('directory_languages') : $copy->line('directory_language') }} : {{ implode(', ', $profile['languages']) }}
                            </p>
                            @endif
                            <a class="oriel-btn oriel-btn--solid" href="{{ route('frontend.services.show', $profile['slug']) }}">
                                {{ $copy->line('directory_discover') }}
                                <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
            <p class="oriel-psychs__empty" data-empty @if ($cards->isNotEmpty()) hidden @endif>{{ $copy->line('directory_empty') }}</p>

            <aside class="oriel-psychs__join">
                <span aria-hidden="true">
                    <svg viewBox="0 0 32 32"><circle cx="11" cy="12" r="3.2" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="21" cy="13" r="2.6" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M4.8 23.2c.8-3.2 3-4.8 6.2-4.8s5.4 1.6 6.2 4.8M18.2 18.8c2.4.2 4.2 1.4 5 3.8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                </span>
                <div>
                    <strong>{{ $copy->line('directory_join_title') }}</strong>
                    <p>{{ $copy->line('directory_join_text') }}</p>
                </div>
                <a class="oriel-btn oriel-btn--on-mint" href="{{ route('frontend.join') }}">
                    {{ $copy->line('directory_join_button') }}
                    <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </aside>
        </div>
    </section>
    <svg class="oriel-psychs__wave" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true">
        <path fill="#14695a" d="M0 46C220 18 420 72 680 58C960 42 1160 8 1440 28V90H0Z"/>
    </svg>
</main>
<script>
(function () {
  const root = document.querySelector('[data-directory]');
  if (!root) return;
  const cards = [...document.querySelectorAll('.oriel-psychs__card')];
  const empty = document.querySelector('[data-empty]');
  const count = root.querySelector('[data-count]');
  const selected = { tag: '', format: '', language: '' };

  function apply() {
    let visible = 0;
    cards.forEach((card) => {
      const ok = (!selected.tag || card.dataset.tags.split('|').includes(selected.tag))
        && (!selected.format || card.dataset.formats.split('|').includes(selected.format))
        && (!selected.language || card.dataset.languages.split('|').includes(selected.language));
      card.hidden = !ok;
      if (ok) visible += 1;
    });
    count.textContent = String(visible);
    empty.hidden = visible !== 0;
    root.querySelector('[data-clear]').classList.toggle('is-on', !selected.tag && !selected.format && !selected.language);
  }

  function closeAll(except) {
    root.querySelectorAll('.oriel-psychs__drop').forEach((drop) => {
      if (drop === except) return;
      drop.classList.remove('is-open');
      drop.querySelector('[aria-expanded]').setAttribute('aria-expanded', 'false');
      drop.querySelector('.oriel-psychs__menu').hidden = true;
    });
  }

  root.querySelectorAll('.oriel-psychs__drop').forEach((drop) => {
    const toggle = drop.querySelector('[aria-expanded]');
    const menu = drop.querySelector('.oriel-psychs__menu');
    const label = toggle.querySelector('[data-filter-label]');
    label.dataset.original = label.textContent;
    const original = label.dataset.original;
    toggle.addEventListener('click', function () {
      const open = toggle.getAttribute('aria-expanded') === 'true';
      closeAll(drop);
      toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
      menu.hidden = open;
      drop.classList.toggle('is-open', !open);
    });
    menu.querySelectorAll('[data-value]').forEach((option) => {
      option.addEventListener('click', function () {
        const key = toggle.dataset.filter;
        const value = option.dataset.value;
        selected[key] = selected[key] === value ? '' : value;
        label.textContent = selected[key] ? option.textContent : original;
        toggle.classList.toggle('is-on', Boolean(selected[key]));
        menu.querySelectorAll('[data-value]').forEach((item) => item.classList.toggle('is-on', item === option && Boolean(selected[key])));
        closeAll();
        apply();
      });
    });
  });

  root.querySelector('[data-clear]').addEventListener('click', function () {
    selected.tag = '';
    selected.format = '';
    selected.language = '';
    root.querySelectorAll('.oriel-psychs__drop').forEach((drop) => {
      const toggle = drop.querySelector('[aria-expanded]');
      const label = toggle.querySelector('[data-filter-label]');
      label.textContent = label.dataset.original;
      toggle.classList.remove('is-on');
      drop.querySelectorAll('[data-value]').forEach((item) => item.classList.remove('is-on'));
    });
    closeAll();
    apply();
  });

  document.addEventListener('click', function (event) {
    if (!root.contains(event.target)) closeAll();
  });
})();
</script>
