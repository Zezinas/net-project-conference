@extends('layouts.app')

@section('title', __('messages.create_conference'))

@section('content')
    <h1 class="mb-4">{{ __('messages.create_conference') }}</h1>

    @include('conferences._form', [
        'formAction' => route('conferences.store'),
        'formMethod' => 'POST',
        'conference' => null,
        'submitLabel' => __('messages.add'),
    ])
@endsection
