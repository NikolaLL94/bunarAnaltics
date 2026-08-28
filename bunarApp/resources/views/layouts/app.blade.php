<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Evidencija bunara')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #0f766e;
            --brand-dark: #0b5a53;
            --bg: #f4f7f6;
            --ink: #1f2937;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--ink);
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: .3px;
        }
        .navbar-custom {
            background: linear-gradient(135deg, var(--brand), var(--brand-dark));
        }
        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link {
            color: #fff !important;
        }
        .page-header {
            margin-bottom: 1.75rem;
        }
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, .06);
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #eef0f2;
            border-radius: 14px 14px 0 0 !important;
            font-weight: 600;
        }
        .btn-brand {
            background: var(--brand);
            border-color: var(--brand);
            color: #fff;
        }
        .btn-brand:hover {
            background: var(--brand-dark);
            border-color: var(--brand-dark);
            color: #fff;
        }
        .table thead th {
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6b7280;
            border-bottom-width: 1px;
        }
        .badge-soft {
            background: #e6f4f1;
            color: var(--brand-dark);
            font-weight: 500;
        }
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #9ca3af;
        }
        a {
            text-decoration: none;
        }




        .main-navbar {
                height: 68px;
                background: #ffffff;
                border-bottom: 1px solid #e5e7eb;
                position: sticky;
                top: 0;
                z-index: 1000;
            }


            .navbar-container {
                max-width: 1400px;
                height: 100%;
                margin: 0 auto;
                padding: 0 24px;

                display: flex;
                align-items: center;
            }


            /* BRAND */

            .navbar-brand-custom {
                display: flex;
                align-items: center;
                gap: 11px;

                text-decoration: none;
                color: #111827;

                margin-right: 42px;
            }


            .brand-icon {
                width: 38px;
                height: 38px;

                border-radius: 10px;

                display: flex;
                align-items: center;
                justify-content: center;

                background: #eff6ff;
                color: #2563eb;

                font-size: 17px;
            }


            .brand-text {
                display: flex;
                flex-direction: column;
                line-height: 1.05;
            }


            .brand-text strong {
                font-size: 15px;
                font-weight: 750;
                color: #111827;
                letter-spacing: -.2px;
            }


            .brand-text span {
                font-size: 10px;
                color: #9ca3af;
                margin-top: 3px;
                letter-spacing: .04em;
                text-transform: uppercase;
            }


            /* NAVIGATION */

            .navbar-nav-custom {
                height: 100%;

                display: flex;
                align-items: center;
                gap: 4px;
            }


            .nav-link-custom {
                height: 100%;
                padding: 0 15px;

                display: flex;
                align-items: center;
                gap: 8px;

                color: #6b7280;
                text-decoration: none;

                font-size: 13px;
                font-weight: 600;

                position: relative;

                transition: color .15s ease;
            }


            .nav-link-custom i {
                font-size: 16px;
            }


            .nav-link-custom:hover {
                color: #111827;
            }


            .nav-link-custom.active {
                color: #2563eb;
            }


            .nav-link-custom.active::after {
                content: "";

                position: absolute;

                left: 12px;
                right: 12px;
                bottom: 0;

                height: 2px;

                background: #2563eb;
                border-radius: 2px 2px 0 0;
            }


            /* RIGHT */

            .navbar-right {
                margin-left: auto;

                display: flex;
                align-items: center;
            }


            .navbar-status {
                display: flex;
                align-items: center;
                gap: 7px;

                font-size: 12px;
                color: #6b7280;
            }


            .status-indicator {
                width: 7px;
                height: 7px;

                border-radius: 50%;

                background: #22c55e;

                box-shadow: 0 0 0 3px #f0fdf4;
            }


            @media (max-width: 700px) {

                .navbar-container {
                    padding: 0 15px;
                }


                .navbar-brand-custom {
                    margin-right: 15px;
                }


                .brand-text span {
                    display: none;
                }


                .nav-link-custom {
                    padding: 0 10px;
                }


                .nav-link-custom span {
                    display: none;
                }


                .navbar-status {
                    display: none;
                }

            }

    </style>
    @stack('styles')
</head>
<body>
<nav class="main-navbar">

    <div class="navbar-container">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="navbar-brand-custom">

            <div class="brand-icon">
                <i class="bi bi-droplet-fill"></i>
            </div>

            <div class="brand-text">
                <strong>Bunar</strong>
                <span>Monitoring</span>
            </div>

        </a>


        {{-- Navigation --}}
        <div class="navbar-nav-custom">

            <a href="{{ route('home') }}"
               class="nav-link-custom {{ request()->routeIs('home') ? 'active' : '' }}">

                <i class="bi bi-grid-1x2"></i>
                <span>Početna</span>

            </a>


            <a href="{{ route('bunari.index') }}"
               class="nav-link-custom {{ request()->routeIs('bunari.*') ? 'active' : '' }}">

                <i class="bi bi-droplet"></i>
                <span>Bunari</span>

            </a>

            <a href="{{ route('metrike.index') }}"
               class="{{ request()->routeIs('metrike.*') ? 'active' : '' }}">

                <i class="bi bi-graph-up-arrow"></i>

                <span>Metrike</span>

            </a>

        </div>


        {{-- Right side --}}
        <div class="navbar-right">

            <div class="navbar-status">
                <span class="status-indicator"></span>
                Sistem aktivan
            </div>

        </div>

    </div>

</nav>

    <div class="container pb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Ispravite sledeće greške:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
