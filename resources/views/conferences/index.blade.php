@extends('layouts.app')

@section('title', __('messages.home_heading'))

@section('content')
    <h1 class="mb-4">{{ __('messages.home_heading') }}</h1>

    @auth
        <a class="btn btn-primary mb-3" href="{{ route('conferences.create') }}">
            {{ __('messages.create_conference') }}
        </a>
    @endauth

    @forelse ($conferences as $conference)
        <article class="card mb-3">
            <div class="card-body">
                <h2 class="h5 card-title">{{ $conference->title }}</h2>
                <p class="card-text">{{ $conference->description }}</p>
                <p class="mb-1">
                    <strong>{{ __('messages.date') }}:</strong>
                    {{ $conference->date->format('Y-m-d') }}
                </p>
                <p class="mb-0">
                    <strong>{{ __('messages.address') }}:</strong>
                    {{ $conference->address }}
                </p>
                <a class="btn btn-outline-primary mt-3"
                   href="{{ route('conferences.show', $conference) }}">
                    {{ __('messages.view') }}
                </a>
                @auth
                    <a class="btn btn-outline-secondary mt-3"
                       href="{{ route('conferences.edit', $conference) }}">
                        {{ __('messages.edit_conference') }}
                    </a>
                    <form
                        method="POST"
                        action="{{ route('conferences.destroy', $conference) }}"
                        class="d-inline"
                        data-confirm-delete
                        data-confirm-title="{{ __('messages.confirm_delete_title') }}"
                        data-confirm-text="{{ __('messages.confirm_delete_text') }}"
                        data-confirm-button="{{ __('messages.delete') }}"
                        data-cancel-button="{{ __('messages.cancel') }}"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-outline-danger mt-3">
                            {{ __('messages.delete') }}
                        </button>
                    </form>
                @endauth
            </div>
        </article>
    @empty
        <p>{{ __('messages.no_conferences') }}</p>
    @endforelse
@endsection
