<form action="{{ $formAction }}" method="POST">
    @csrf

    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div class="mb-3">
        <label for="title" class="form-label">{{ __('messages.title') }}</label>
        <input
            id="title"
            name="title"
            type="text"
            class="form-control @error('title') is-invalid @enderror"
            value="{{ old('title', $conference?->title) }}"
            required
        >
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">{{ __('messages.description') }}</label>
        <textarea
            id="description"
            name="description"
            class="form-control @error('description') is-invalid @enderror"
            rows="5"
            required
        >{{ old('description', $conference?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="date" class="form-label">{{ __('messages.date') }}</label>
        <input
            id="date"
            name="date"
            type="date"
            class="form-control @error('date') is-invalid @enderror"
            value="{{ old('date', $conference?->date?->format('Y-m-d')) }}"
            required
        >
        @error('date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="address" class="form-label">{{ __('messages.address') }}</label>
        <input
            id="address"
            name="address"
            type="text"
            class="form-control @error('address') is-invalid @enderror"
            value="{{ old('address', $conference?->address) }}"
            required
        >
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">
        {{ $submitLabel }}
    </button>
</form>
