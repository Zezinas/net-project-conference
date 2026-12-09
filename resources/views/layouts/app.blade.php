<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('messages.app_name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar bg-body-tertiary">
        <div class="container">
            <div class="d-flex align-items-center gap-3">
                <a class="navbar-brand" href="{{ route('conferences.index') }}">
                    {{ __('messages.app_name') }}
                </a>
                <a class="nav-link" href="{{ route('conferences.index') }}">
                    {{ __('messages.home') }}
                </a>
            </div>

            <div class="d-flex align-items-center gap-3">
                @php
                    $targetLocale = app()->getLocale() === 'en' ? 'lt' : 'en';
                @endphp

                <form method="POST" action="{{ route('language.switch') }}" class="m-0">
                    @csrf
                    <input type="hidden" name="locale" value="{{ $targetLocale }}">
                    <button type="submit" class="btn btn-outline-secondary">
                        {{ strtoupper($targetLocale) }}
                    </button>
                </form>

                @guest
                    <a class="nav-link" href="{{ route('login') }}">
                        {{ __('messages.login') }}
                    </a>
                @endguest

                @auth
                    <span class="navbar-text">{{ auth()->user()->email }}</span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary">
                            {{ __('messages.logout') }}
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>
</body>
</html>
