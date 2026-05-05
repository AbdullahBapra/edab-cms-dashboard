<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'EDAP CMS') – EDAP CMS</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- EDAP CMS Auth Stylesheet --}}
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    {{-- Page-specific styles (optional) --}}
    @stack('styles')
</head>
<body>

    {{-- Animated background blobs --}}
    <div class="bg-blob blob-1"></div>
    <div class="bg-blob blob-2"></div>
    <div class="bg-blob blob-3"></div>

    {{-- Page wrapper --}}
    <div class="page-wrap">

        {{-- EDAP Logo --}}
        <a href="{{ url('/') }}" class="logo">
           <img src="/assets/img/logo.png" alt="">
        </a>

        {{-- Auth card --}}
        <div class="login-shell">
            <div class="card-accent"></div>

            <div class="panel-right">

                {{-- Flash messages --}}
                @if (session('status'))
                    <div class="alert-flash alert-flash--success">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert-flash alert-flash--error">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Page content --}}
                @yield('content')

            </div>
        </div>

    </div>{{-- /.page-wrap --}}

    {{-- Page-specific scripts (optional) --}}
    @stack('scripts')

</body>
</html>