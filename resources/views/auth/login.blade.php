<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Admin authentication page">
    <title>{{ __('Login') }} | {{ config('app.name', 'Admin') }}</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Custom Auth Styles -->
    <style>
        :root {
            --bs-primary: #0d6efd;
            --bs-body-bg: #ffffff;
            --bs-body-color: #212529;
            --bs-border-color: #dee2e6;
        }

        html[data-theme="dark"] {
            --bs-body-bg: #1a1d23;
            --bs-body-color: #e9ecef;
            --bs-border-color: #495057;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
        }

        body {
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            transition: background-color 0.3s ease, color 0.3s ease;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }

        .auth-body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }

        .icon-button {
            background: none;
            border: none;
            cursor: pointer;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            font-size: 1.25rem;
            transition: background-color 0.2s ease;
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            color: var(--bs-body-color);
        }

        .icon-button:hover {
            background-color: rgba(0, 0, 0, 0.1);
        }

        html[data-theme="dark"] .icon-button:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .auth-page {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            width: 100%;
        }

        .auth-card {
            background: var(--bs-body-bg);
            border: 1px solid var(--bs-border-color);
            border-radius: 12px;
            padding: 40px;
            max-width: 450px;
            width: 100%;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .auth-brand {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            margin-bottom: 40px;
            color: inherit;
        }

        .auth-brand:hover {
            color: inherit;
        }

        .brand-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            border-radius: 8px;
            color: white;
            font-size: 1.5rem;
        }

        .auth-brand span:last-child {
            display: flex;
            flex-direction: column;
        }

        .auth-brand strong {
            font-size: 1.25rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .auth-brand small {
            font-size: 0.875rem;
            color: var(--bs-secondary);
            margin-top: 2px;
        }

        .auth-visual {
            display: none;
            margin-bottom: 30px;
        }

        .auth-visual img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .eyebrow {
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6c757d;
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .form-control {
            padding: 10px 12px;
            border-radius: 6px;
            border: 1px solid var(--bs-border-color);
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            font-size: 0.95rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
            color: var(--bs-body-color);
            background-color: var(--bs-body-bg);
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            margin-top: 3px;
            border: 1px solid var(--bs-border-color);
            border-radius: 4px;
            cursor: pointer;
            accent-color: #0d6efd;
        }

        .form-check-label {
            margin-bottom: 0;
            cursor: pointer;
            font-size: 0.95rem;
        }

        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
            font-weight: 500;
            padding: 10px 16px;
            border-radius: 6px;
            transition: background-color 0.2s ease, border-color 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary:hover {
            background-color: #0a58ca;
            border-color: #0a58ca;
        }

        .btn-primary:active {
            background-color: #0a3622;
            border-color: #0a3622;
        }

        .btn-primary:disabled {
            background-color: #6c757d;
            border-color: #6c757d;
            cursor: not-allowed;
        }

        .auth-footer {
            text-align: center;
            margin-top: 30px;
            font-size: 0.95rem;
            color: var(--bs-secondary);
        }

        .auth-footer a {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .auth-footer a:hover {
            color: #0a58ca;
            text-decoration: underline;
        }

        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 4px;
        }

        .d-flex {
            display: flex;
        }

        .justify-content-between {
            justify-content: space-between;
        }

        .align-items-center {
            align-items: center;
        }

        .w-100 {
            width: 100%;
        }

        .mb-0 {
            margin-bottom: 0;
        }

        .mb-1 {
            margin-bottom: 0.25rem;
        }

        .mb-3 {
            margin-bottom: 1rem;
        }

        .mb-4 {
            margin-bottom: 1.5rem;
        }

        .mt-4 {
            margin-top: 1.5rem;
        }

        .fw-semibold {
            font-weight: 600;
        }

        .small {
            font-size: 0.875rem;
        }

        .text-muted {
            color: #6c757d;
        }

        .h3 {
            font-size: 1.75rem;
            font-weight: 700;
        }

        .validation-errors {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 1.5rem;
        }

        .validation-errors ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .validation-errors li {
            margin: 0;
        }

        .status-message {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 1.5rem;
        }

        .needs-validation .form-control:invalid {
            border-color: #dc3545;
        }

        .needs-validation .form-control:valid {
            border-color: #28a745;
        }

        @media (max-width: 576px) {
            .auth-card {
                padding: 30px 20px;
            }

            .auth-brand {
                margin-bottom: 30px;
            }

            .h3 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body class="auth-body">
    <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
        <i class="bi bi-moon-stars" data-theme-icon aria-hidden="true"></i>
    </button>

    <main class="auth-page">
        <section class="auth-card">
            <a class="auth-brand" href="{{ url('/') }}">
                <span class="brand-icon">
                    <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i>
                </span>
                <span>
                    <strong>{{ config('app.name', 'Admin') }}</strong>
                    <small>{{ __('Sign in to your admin workspace.') }}</small>
                </span>
            </a>

            <x-validation-errors class="validation-errors mb-4" />

            @session('status')
                <div class="status-message">
                    {{ $value }}
                </div>
            @endsession

            <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
                @csrf

                <div class="mb-4">
                    <p class="eyebrow mb-1">{{ __('Secure Access') }}</p>
                    <h1 class="h3 mb-1">{{ __('Login') }}</h1>
                    <p class="text-muted mb-0">{{ __('Sign in to your admin workspace.') }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="email">{{ __('Email Address') }}</label>
                    <input 
                        class="form-control @error('email') is-invalid @enderror" 
                        id="email" 
                        type="email" 
                        name="email"
                        value="{{ old('email') }}"
                        required 
                        autofocus
                        autocomplete="username"
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="invalid-feedback">{{ __('Enter a valid email.') }}</div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label class="form-label" for="password">{{ __('Password') }}</label>
                        @if (Route::has('password.request'))
                            <a class="small fw-semibold" href="{{ route('password.request') }}">{{ __('Forgot?') }}</a>
                        @endif
                    </div>
                    <input 
                        class="form-control @error('password') is-invalid @enderror" 
                        id="password" 
                        type="password" 
                        name="password"
                        required
                        autocomplete="current-password"
                        minlength="6"
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="invalid-feedback">{{ __('Password must be at least 6 characters.') }}</div>
                </div>

                <div class="form-check mb-4">
                    <input 
                        class="form-check-input" 
                        type="checkbox" 
                        id="remember_me"
                        name="remember"
                    >
                    <label class="form-check-label" for="remember_me">
                        {{ __('Remember me') }}
                    </label>
                </div>

                <button class="btn btn-primary w-100" type="submit">
                    <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> {{ __('Sign In') }}
                </button>
            </form>

            <div class="auth-footer">
                {{ __('New here?') }} 
                @if (Route::has('register'))
                    <a href="{{ route('register') }}">{{ __('Create an account') }}</a>
                @endif
            </div>
        </section>
    </main>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Theme Toggle Script -->
    <script>
        function initializeTheme() {
            const htmlElement = document.documentElement;
            const themeToggle = document.querySelector('[data-theme-toggle]');
            const themeIcon = document.querySelector('[data-theme-icon]');
            
            // Check for saved theme preference or default to light mode
            const savedTheme = localStorage.getItem('theme') || 'light';
            htmlElement.setAttribute('data-theme', savedTheme);
            updateThemeIcon(savedTheme, themeIcon);
            
            // Theme toggle listener
            themeToggle?.addEventListener('click', () => {
                const currentTheme = htmlElement.getAttribute('data-theme');
                const newTheme = currentTheme === 'light' ? 'dark' : 'light';
                htmlElement.setAttribute('data-theme', newTheme);
                localStorage.setItem('theme', newTheme);
                updateThemeIcon(newTheme, themeIcon);
            });
        }

        function updateThemeIcon(theme, icon) {
            if (icon) {
                icon.classList.remove('bi-moon-stars', 'bi-sun-fill');
                icon.classList.add(theme === 'light' ? 'bi-moon-stars' : 'bi-sun-fill');
            }
        }

        // Initialize theme on page load
        document.addEventListener('DOMContentLoaded', initializeTheme);

        // Form validation
        (function() {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>
</html>
