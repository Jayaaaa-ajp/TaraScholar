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
                background-color: #F0F9FF;
                color: #1F2937;
            }

            header {
                background: linear-gradient(135deg, var(--sky-blue) 0%, var(--dark-sky) 100%);
                color: white;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            nav {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 1rem 2rem;
                max-width: 1200px;
                margin: 0 auto;
            }

            .logo {
                font-size: 1.5rem;
                font-weight: 700;
                text-decoration: none;
                color: white;
            }

            .nav-links {
                display: flex;
                gap: 2rem;
                list-style: none;
            }

            .nav-links a {
                color: white;
                text-decoration: none;
                transition: opacity 0.3s;
            }

            .nav-links a:hover {
                opacity: 0.8;
            }

            .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 2rem;
            }

            .card {
                background: white;
                border-radius: 8px;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                padding: 1.5rem;
                margin-bottom: 1.5rem;
                border-top: 4px solid var(--sky-blue);
            }

            .btn {
                display: inline-block;
                padding: 0.75rem 1.5rem;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                text-decoration: none;
                font-weight: 500;
                transition: all 0.3s;
                text-align: center;
            }

            .btn-primary {
                background-color: var(--sky-blue);
                color: white;
            }

            .btn-primary:hover {
                background-color: var(--dark-sky);
                transform: translateY(-2px);
                box-shadow: 0 4px 8px rgba(14, 165, 233, 0.3);
            }

            .btn-secondary {
                background-color: #6B7280;
                color: white;
            }

            .btn-secondary:hover {
                background-color: #4B5563;
            }

            .btn-danger {
                background-color: #EF4444;
                color: white;
            }

            .btn-danger:hover {
                background-color: #DC2626;
            }

            .btn-success {
                background-color: #10B981;
                color: white;
            }

            .btn-success:hover {
                background-color: #059669;
            }

            .alert {
                padding: 1rem;
                border-radius: 6px;
                margin-bottom: 1rem;
            }

            .alert-success {
                background-color: #D1FAE5;
                color: #065F46;
                border-left: 4px solid #10B981;
            }

            .alert-error {
                background-color: #FEE2E2;
                color: #7F1D1D;
                border-left: 4px solid #EF4444;
            }

            .form-group {
                margin-bottom: 1.5rem;
            }

            .form-group label {
                display: block;
                margin-bottom: 0.5rem;
                font-weight: 500;
                color: #374151;
            }

            .form-group input,
            .form-group textarea,
            .form-group select {
                width: 100%;
                padding: 0.75rem;
                border: 1px solid #D1D5DB;
                border-radius: 6px;
                font-family: inherit;
                font-size: 1rem;
            }

            .form-group input:focus,
            .form-group textarea:focus,
            .form-group select:focus {
                outline: none;
                border-color: var(--sky-blue);
                box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
            }

            .form-group textarea {
                resize: vertical;
                min-height: 120px;
            }

            .grid {
                display: grid;
                gap: 1.5rem;
            }

            .grid-2 {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            }

            .grid-3 {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }

            .scholarship-card {
                background: white;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                transition: all 0.3s;
                display: flex;
                flex-direction: column;
            }

            .scholarship-card:hover {
                box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
                transform: translateY(-4px);
            }

            .scholarship-card-header {
                background: linear-gradient(135deg, var(--sky-blue) 0%, var(--dark-sky) 100%);
                color: white;
                padding: 1.5rem;
                position: relative;
                min-height: 120px;
                display: flex;
                flex-direction: column;
                justify-content: flex-end;
            }

            .scholarship-card-header.has-photo {
                background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(255,255,255,0.80));
                color: #111;
            }

            .scholarship-card-header.has-photo .scholarship-card-title,
            .scholarship-card-header.has-photo .scholarship-card-provider {
                color: #111;
            }

            .scholarship-card-header::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                filter: blur(1.5px);
                z-index: 1;
                opacity: 0;
                transition: opacity 0.3s;
            }

            .scholarship-card-header.has-photo {
                background: linear-gradient(135deg, rgba(2, 132, 199, 0.9) 0%, rgba(3, 105, 161, 0.9) 100%);
            }

            .scholarship-card-header > * {
                position: relative;
                z-index: 2;
            }

            .scholarship-card-title {
                font-size: 1.25rem;
                font-weight: 700;
                margin-bottom: 0.5rem;
                color: #111;
                text-shadow: 0 0 2px rgba(255,255,255,0.6);
            }

            .scholarship-card-provider {
                font-size: 0.9rem;
                opacity: 0.9;
            }

            .scholarship-card-body {
                padding: 1.5rem;
                flex-grow: 1;
            }

            .scholarship-card-footer {
                padding: 1.5rem;
                background-color: #F9FAFB;
                border-top: 1px solid #E5E7EB;
            }

            .badge {
                display: inline-block;
                padding: 0.25rem 0.75rem;
                border-radius: 9999px;
                font-size: 0.85rem;
                font-weight: 500;
            }

            .badge-active {
                background-color: #D1FAE5;
                color: #065F46;
            }

            .badge-pending {
                background-color: #FEF3C7;
                color: #92400E;
            }

            .badge-viewed {
                background-color: #E0F2FE;
                color: #0C4A6E;
            }

            .badge-approved {
                background-color: #D1FAE5;
                color: #065F46;
            }

            .badge-rejected {
                background-color: #FEE2E2;
                color: #7F1D1D;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                background: white;
            }

            th {
                background-color: var(--light-sky);
                color: var(--dark-sky);
                padding: 1rem;
                text-align: left;
                font-weight: 600;
                border-bottom: 2px solid var(--sky-blue);
            }

            td {
                padding: 1rem;
                border-bottom: 1px solid #E5E7EB;
            }

            tr:hover {
                background-color: #F9FAFB;
            }

            .text-muted {
                color: #6B7280;
                font-size: 0.9rem;
            }

            footer {
                background-color: #1F2937;
                color: white;
                text-align: center;
                padding: 2rem;
                margin-top: 4rem;
            }

            .button-group {
                display: flex;
                gap: 0.5rem;
                flex-wrap: wrap;
            }

            .status-badge {
                padding: 0.5rem 1rem;
                border-radius: 6px;
                font-weight: 500;
                font-size: 0.9rem;
            }

            .stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1.5rem;
                margin-bottom: 2rem;
            }

            .stat-card {
                background: white;
                padding: 1.5rem;
                border-radius: 8px;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                border-left: 4px solid var(--sky-blue);
            }

            .stat-card h3 {
                font-size: 0.9rem;
                color: #6B7280;
                margin-bottom: 0.5rem;
                text-transform: uppercase;
            }

            .stat-card .number {
                font-size: 2rem;
                font-weight: 700;
                color: var(--sky-blue);
            }

            @media (max-width: 768px) {
                nav {
                    flex-direction: column;
                    gap: 0.75rem;
                    padding: 0.75rem;
                }

                .logo {
                    font-size: 1.2rem;
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                    width: 100%;
                    justify-content: center;
                    margin-bottom: 0.5rem;
                }

                .logo img {
                    width: 32px !important;
                }

                .nav-links {
                    flex-wrap: wrap;
                    gap: 0.75rem;
                    justify-content: center;
                    width: 100%;
                }

                .nav-links li {
                    display: flex;
                    align-items: center;
                }

                .nav-links a,
                .nav-links button,
                .nav-links form {
                    font-size: 0.9rem;
                    padding: 0.5rem 1rem;
                }

                .nav-links form {
                    display: contents;
                }

                .nav-links button {
                    padding: 0.5rem 1rem;
                    background: none;
                    border: none;
                    color: white;
                    cursor: pointer;
                }

                .container {
                    padding: 1rem;
                }

                .grid-3 {
                    grid-template-columns: 1fr;
                }
            }

            @media (max-width: 480px) {
                nav {
                    padding: 0.5rem;
                    gap: 0.5rem;
                }

                .logo {
                    font-size: 1rem;
                    gap: 0.25rem;
                    margin-bottom: 0.25rem;
                }

                .logo img {
                    width: 28px !important;
                }

                .nav-links {
                    gap: 0.5rem;
                }

                .nav-links li {
                    flex: 1 1 auto;
                    min-width: 80px;
                    text-align: center;
                }

                .nav-links a,
                .nav-links button {
                    font-size: 0.8rem;
                    padding: 0.4rem 0.6rem;
                    display: block;
                    width: 100%;
                }
            }
        </style>
    </head>
    <body>
        <header>
            <nav>
                <a href="{{ route('welcome') }}" class="logo" style="display: inline-flex; align-items: center; gap: 0.75rem;">
                    <img src="/images/logo.png" alt="Tara Scholar logo" style="width: 100px; height: auto; display: block;" />
                    Tara Scholar
                </a>
                <ul class="nav-links">
                    <li><a href="{{ route('scholarships.index') }}">Scholarships</a></li>
                    @auth
                        @if(Auth::user()->isStudent())
                            <li><a href="{{ route('scholarships.my-applications') }}">My Reviews</a></li>
                        @endif
                        @if(Auth::user()->isAdmin())
                            <li><a href="{{ route('admin.scholarships.index') }}">Manage Scholarships</a></li>
                            <li><a href="{{ route('admin.applications.index') }}">Review Dashboard</a></li>
                        @endif
                        <li>
                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="nav-links" style="background: none; border: none; color: white; cursor: pointer;">Logout</button>
                            </form>
                        </li>
                    @endauth
                    @guest
                        <li><a href="{{ route('login') }}">Login</a></li>
                        <li><a href="{{ route('register') }}">Register</a></li>
                    @endguest
                </ul>
            </nav>
        </header>

        <main>
            <div class="container">
                @if($errors->any())
                    @foreach($errors->all() as $error)
                        <div class="alert alert-error">{{ $error }}</div>
                    @endforeach
                @endif

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error">{{ session('error') }}</div>
                @endif

                @yield('content')
            </div>
        </main>

        <footer>
            <p>&copy; 2026 Tara Scholar System. All rights reserved.</p>
        </footer>
    </body>
</html>
