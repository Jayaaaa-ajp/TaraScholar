<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Tara Scholar')</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            :root {
                --sky-blue: #0EA5E9;
                --light-sky: #E0F2FE;
                --dark-sky: #0284C7;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Figtree', sans-serif;
                background: linear-gradient(rgba(255, 255, 255, 0.82), rgba(255, 255, 255, 0.82)), url('{{ asset('images/home-bg.jpg') }}');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                min-height: 100vh;
                color: #1F2937;
            }

            .auth-container {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 2rem;
            }

            .auth-card {
                background: white;
                border-radius: 12px;
                box-shadow: 0 10px 25px rgba(14, 165, 233, 0.1);
                border: 1px solid rgba(14, 165, 233, 0.1);
                width: 100%;
                max-width: 420px;
                overflow: hidden;
            }

            .auth-header {
                background: linear-gradient(135deg, var(--sky-blue) 0%, var(--dark-sky) 100%);
                color: white;
                padding: 2rem;
                text-align: center;
            }

            .auth-header h1 {
                font-size: 1.75rem;
                font-weight: 700;
                margin-bottom: 0.5rem;
            }

            .auth-header p {
                opacity: 0.9;
                font-size: 0.95rem;
            }

            .auth-body {
                padding: 2rem;
            }

            .form-group {
                margin-bottom: 1.5rem;
            }

            .form-label {
                display: block;
                font-weight: 600;
                color: #374151;
                margin-bottom: 0.5rem;
                font-size: 0.9rem;
            }

            .form-input {
                width: 100%;
                padding: 0.75rem 1rem;
                border: 2px solid #E5E7EB;
                border-radius: 8px;
                font-size: 1rem;
                transition: all 0.2s ease;
                background-color: #FFFFFF;
            }

            .form-input:focus {
                outline: none;
                border-color: var(--sky-blue);
                box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
            }

            .form-input:invalid {
                border-color: #EF4444;
            }

            .checkbox-group {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                margin-bottom: 1.5rem;
            }

            .checkbox-input {
                width: 1rem;
                height: 1rem;
                accent-color: var(--sky-blue);
            }

            .checkbox-label {
                font-size: 0.9rem;
                color: #6B7280;
                cursor: pointer;
            }

            .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0.75rem 1.5rem;
                border-radius: 8px;
                font-weight: 600;
                font-size: 1rem;
                text-decoration: none;
                border: none;
                cursor: pointer;
                transition: all 0.2s ease;
                min-height: 48px;
            }

            .btn-primary {
                background: linear-gradient(135deg, var(--sky-blue) 0%, var(--dark-sky) 100%);
                color: white;
                width: 100%;
            }

            .btn-primary:hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
            }

            .btn-secondary {
                background: white;
                color: var(--sky-blue);
                border: 2px solid var(--sky-blue);
            }

            .btn-secondary:hover {
                background: var(--sky-blue);
                color: white;
            }

            .auth-footer {
                padding: 1.5rem 2rem;
                background: #F9FAFB;
                border-top: 1px solid #E5E7EB;
                text-align: center;
            }

            .auth-footer a {
                color: var(--sky-blue);
                text-decoration: none;
                font-weight: 500;
            }

            .auth-footer a:hover {
                text-decoration: underline;
            }

            .error-message {
                color: #EF4444;
                font-size: 0.875rem;
                margin-top: 0.25rem;
                display: block;
            }

            .logo-link {
                display: inline-block;
                margin-bottom: 1rem;
                text-decoration: none;
                color: white;
                font-size: 1.5rem;
                font-weight: 700;
            }

            .logo-link:hover {
                opacity: 0.9;
            }

            @media (max-width: 640px) {
                .auth-container {
                    padding: 1rem;
                }

                .auth-card {
                    margin: 0;
                }

                .auth-header {
                    padding: 1.5rem;
                }

                .auth-body {
                    padding: 1.5rem;
                }
            }
        </style>
    </head>
    <body>
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <a href="{{ route('welcome') }}" class="logo-link" style="display: inline-flex; align-items: center; gap: 0.75rem;">
                        <img src="/images/logo.png" alt="Tara Scholar logo" style="width: 36px; height: auto; display: block;" />
                        Tara Scholar
                    </a>
                    <h1>@yield('page-title', 'Welcome Back')</h1>
                    <p>@yield('page-subtitle', 'Sign in to your account')</p>
                </div>
                <div class="auth-body">
                    @yield('content')
                </div>
                <div class="auth-footer">
                    @yield('auth-footer')
                </div>
            </div>
        </div>
    </body>
</html>
