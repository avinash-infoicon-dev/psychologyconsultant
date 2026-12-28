<aside class="oriel-profile__cta">
    <span aria-hidden="true">
        <svg viewBox="0 0 32 32"><circle cx="11" cy="12" r="3.2" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="21" cy="13" r="2.6" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M4.8 23.2c.8-3.2 3-4.8 6.2-4.8s5.4 1.6 6.2 4.8M18.2 18.8c2.4.2 4.2 1.4 5 3.8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
    </span>
    <div>
        <strong>{{ str_replace(':name', $profile['first'], $copy->line('directory_cta_title')) }}</strong>
        <p>{{ $copy->line('directory_cta_text') }}</p>
    </div>
    @if ($canMessage)
        @if (! $relationship || in_array($relationship->status, ['rejected', 'closed'], true))
            <form action="{{ route('frontend.patient.relationships.store') }}" method="post">
                @csrf
                <input type="hidden" name="psychologist_id" value="{{ $professional->id }}">
                <button type="submit" class="oriel-btn oriel-btn--solid">
                    {{ __('relationship.request_consultation') }}
                    <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </form>
        @elseif ($relationship->status === 'pending')
            <button type="button" class="oriel-btn oriel-btn--ghost" disabled>
                {{ __('relationship.status_pending') }}
            </button>
        @elseif ($relationship->status === 'accepted')
            <form action="{{ route('frontend.patient.relationships.activate', $relationship) }}" method="post">
                @csrf
                <button type="submit" class="oriel-btn oriel-btn--solid">
                    {{ __('relationship.status_accepted_pay') }}
                    <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </form>
        @elseif ($relationship->status === 'active')
            <form action="{{ route('frontend.patient.conversations.store') }}" method="post">
                @csrf
                <input type="hidden" name="professional_uuid" value="{{ $professional->uuid }}">
                <button type="submit" class="oriel-btn oriel-btn--solid">
                    {{ $copy->line('directory_exchange') }}
                    <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
            </form>
        @endif
    @endif
</aside>
