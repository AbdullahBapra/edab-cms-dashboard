@extends('layouts.auth')

@section('title', 'Login')

@section('content')

    {{-- Card header --}}
    <p class="form-eyebrow">CMS Portal</p>
    <h1 class="form-title">Welcome back 👋</h1>
    <p class="form-subtitle">Sign in to your EDAP CMS account to continue.</p>

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="alert-flash alert-flash--error">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Login form --}}
    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="field-group">
            <label class="field-label" for="email">Email Address</label>
            <div class="field-wrap">
                <span class="field-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="2" y="4" width="20" height="16" rx="2"/>
                        <polyline points="2,4 12,13 22,4"/>
                    </svg>
                </span>
                <input
                    id="email"
                    type="email"
                    name="email"
                    class="field-input @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
                    placeholder="admin@edap.com.pk"
                    autocomplete="email"
                    autofocus
                    required
                >
            </div>
            @error('email')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Password --}}
        <div class="field-group">
            <label class="field-label" for="password">Password</label>
            <div class="field-wrap">
                <span class="field-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="11" rx="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </span>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="field-input @error('password') is-invalid @enderror"
                    placeholder="••••••••••"
                    autocomplete="current-password"
                    required
                >
            </div>
            @error('password')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Remember me + Forgot password --}}
        <div class="field-extras">
            <label class="check-label">
                <input
                    type="checkbox"
                    name="remember"
                    {{ old('remember') ? 'checked' : '' }}
                >
                Remember me
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot-link">
                    Forgot password?
                </a>
            @endif
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn-login">
            Sign In to CMS
        </button>

    </form>

@endsection