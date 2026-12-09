@extends('layouts.app')

@section('title', __('messages.home_heading'))

@section('content')
    <h1 class="mb-4">{{ __('messages.home_heading') }}</h1>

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
            </div>
        </article>
    @empty
        <p>{{ __('messages.no_conferences') }}</p>
    @endforelse
@endsection
