@extends('layouts.app')

@section('title', $conference->title)

@section('content')
    <a class="btn btn-link px-0 mb-3" href="{{ route('conferences.index') }}">
        {{ __('messages.back_to_list') }}
    </a>

    <article class="card">
        <div class="card-body">
            <h1 class="h3 card-title">{{ $conference->title }}</h1>
            <p class="card-text">{{ $conference->description }}</p>
            <p>
                <strong>{{ __('messages.date') }}:</strong>
                {{ $conference->date->format('Y-m-d') }}
            </p>
            <p class="mb-0">
                <strong>{{ __('messages.address') }}:</strong>
                {{ $conference->address }}
            </p>
        </div>
    </article>
@endsection
