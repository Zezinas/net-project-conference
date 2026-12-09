@extends('layouts.app')

@section('title', __('messages.login_title'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h1 class="h3 mb-4">{{ __('messages.login_title') }}</h1>

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">
                                {{ __('messages.email') }}
                            </label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                autocomplete="username"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                {{ __('messages.password') }}
                            </label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                class="form-control"
                                autocomplete="current-password"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary">
                            {{ __('messages.login') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
