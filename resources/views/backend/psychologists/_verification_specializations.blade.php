@php
  $selectedIds = collect(old('specialization_ids', $professional->specializations->pluck('id')->all()))
      ->map(fn ($id) => (int) $id)
      ->all();
@endphp

<div class="card mb-3">
  <div class="card-header">
    <h3 class="card-title mb-0">{{ __('backend.psychologists.specializations') }}</h3>
  </div>
  <div class="card-body">
    <p class="text-muted">{{ __('backend.psychologists.specializations_help') }}</p>

    @permission('psychologists.verify')
      <form action="{{ route('admin.psychologists.specializations.update', $psychologist) }}" method="post" class="mb-4">
        @csrf
        @if ($specializations->isEmpty())
          <p class="text-muted mb-3">{{ __('backend.psychologists.specializations_empty') }}</p>
        @else
          <div class="row g-2 mb-3">
            @foreach ($specializations as $specialization)
              <div class="col-md-6">
                <label class="d-flex align-items-center gap-2 mb-0">
                  <input
                    type="checkbox"
                    name="specialization_ids[]"
                    value="{{ $specialization->id }}"
                    @checked(in_array((int) $specialization->id, $selectedIds, true))
                  >
                  <span>{{ $specialization->name }}</span>
                </label>
              </div>
            @endforeach
          </div>
        @endif
        @error('specialization_ids')
          <div class="text-danger small mb-2">{{ $message }}</div>
        @enderror
        <button type="submit" class="btn btn-primary">{{ __('backend.psychologists.specializations_save') }}</button>
      </form>
    @endpermission

    @permission('specializations.create')
      <form action="{{ route('admin.psychologists.specializations.store', $psychologist) }}" method="post" class="border-top pt-3">
        @csrf
        <h4 class="h6">{{ __('backend.psychologists.specialization_create') }}</h4>
        <div class="row g-2">
          @foreach (\App\Support\Locales::codes() as $locale)
            <div class="col-md-6">
              <label class="form-label" for="new_specialization_{{ $locale }}">
                {{ __('backend.psychologists.specialization_name', ['locale' => strtoupper($locale)]) }}
              </label>
              <input
                type="text"
                name="translations[{{ $locale }}][name]"
                id="new_specialization_{{ $locale }}"
                class="form-control @error('translations.'.$locale.'.name') is-invalid @enderror"
                value="{{ old('translations.'.$locale.'.name') }}"
                required
                maxlength="255"
              >
              @error('translations.'.$locale.'.name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
          @endforeach
        </div>
        <button type="submit" class="btn btn-outline-primary mt-3">{{ __('backend.psychologists.specialization_add') }}</button>
      </form>
    @endpermission
  </div>
</div>
