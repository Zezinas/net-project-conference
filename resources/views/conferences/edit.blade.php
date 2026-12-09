@extends('layouts.app')

@section('title', __('messages.edit_conference'))

@section('content')
    <h1 class="mb-4">{{ __('messages.edit_conference') }}</h1>

    @include('conferences._form', [
        'formAction' => route('conferences.update', $conference),
        'formMethod' => 'PUT',
        'conference' => $conference,
        'submitLabel' => __('messages.update'),
    ])
@endsection
