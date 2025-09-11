<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicine App</title>

    {{-- Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    {{-- Custom Styles --}}
    <style>
        .bg-soft-pink {
            background-color: #f2a5b3 !important;
        }

        .active-soft-pink {
            background-color: #d81b60 !important;
            color: #fff !important;
        }

        .nav-link:hover {
            background-color: #ec407a !important;
        }

        /* Style untuk pemisah section */
        .sidebar-heading {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #fff;
            opacity: 0.8;
            padding: 0.5rem 0.75rem;
            margin-top: 0.5rem;
        }

        .sidebar-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.3);
            margin: 0.5rem 0;
        }
    </style>

    @stack('styles')
</head>
<body>

    <div class="d-flex">
        {{-- Sidebar --}}
        <nav class="d-flex flex-column flex-shrink-0 p-3 text-white bg-soft-pink" style="width: 250px; height: 100vh;">
            {{-- Selalu muncul --}}
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center mb-3 text-white text-decoration-none">
                <span class="fs-5 fw-bold">💊 Medicine </span>
            </a>
            <hr>

            {{-- Semua menu hanya untuk user login --}}
            @auth
            <ul class="nav nav-pills flex-column mb-auto small">
                {{-- Dashboard --}}
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link text-white {{ request()->routeIs('dashboard') ? 'active-soft-pink' : '' }}">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                </li>

                {{-- Medicines (Admin Only) --}}
                @if(auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a href="{{ route('medicines.index') }}"
                           class="nav-link text-white {{ request()->routeIs('medicines.*') ? 'active-soft-pink' : '' }}">
                            <i class="fas fa-pills me-2"></i> Medicines
                        </a>
                    </li>
                @endif

                {{-- === ACTIVITY SECTION === --}}
                <div class="sidebar-divider"></div>
                <div class="sidebar-heading">Activity</div>
                <li class="nav-item">
                    <a href="{{ route('orders.index') }}"
                       class="nav-link text-white {{ request()->routeIs('orders.index') ? 'active-soft-pink' : '' }}">
                        <i class="fas fa-shopping-cart me-2"></i>
                            @if(auth()->user()->role === 'admin')
                                Orders Submission
                            @else
                                Orders
                            @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('orders.history') }}"
                       class="nav-link text-white {{ request()->routeIs('orders.history') ? 'active-soft-pink' : '' }}">
                        <i class="fas fa-receipt me-2"></i> Payment History
                    </a>
                </li>

                
                {{-- === SUPPORT SECTION === --}}
                @if(auth()->user()->role === 'user')
                <div class="sidebar-divider"></div>
                <div class="sidebar-heading">Support</div>
                <li class="nav-item">
                    <a href="{{route('orders.about') }}" 
                        class="nav-link text-white {{ request()->routeIs('orders.about') ? 'active-soft-pink' : '' }}">
                        <i class="fas fa-info-circle me-2"></i> About
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('orders.help') }}" 
                        class="nav-link text-white {{ request()->routeIs('orders.help') ? 'active-soft-pink' : '' }}">
                        <i class="fas fa-life-ring me-2"></i> Help & Support
                    </a>
                </li>
                @endif

                {{-- Users (Admin Only) --}}
                @if(auth()->user()->role === 'admin')
                    <div class="sidebar-divider"></div>
                    <div class="sidebar-heading">Management</div>
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}"
                           class="nav-link text-white {{ request()->routeIs('users.*') ? 'active-soft-pink' : '' }}">
                            <i class="fas fa-users me-2"></i> Users
                        </a>
                    </li>
                @endif

                {{-- Users (Admin Only) --}}
                @if(auth()->user()->role === 'admin')
                    <div class="sidebar-divider"></div>
                    <div class="sidebar-heading">Setting</div>
                    <li class="nav-item">
                        <a href="{{ route('settings.index') }}"
                           class="nav-link text-white {{ request()->routeIs('settings..index') ? 'active-soft-pink' : '' }}">
                            <i class="fas fa-users me-2"></i> Setting
                        </a>
                    </li>
                @endif
            </ul>

            <hr>

            {{-- User Dropdown --}}
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle"
                   id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                    <strong>{{ Auth::user()->name }}</strong>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
            @endauth
        </nav>

        {{-- Main Content --}}
        <div class="flex-grow-1 p-4">
            @yield('content')
        </div>
    </div>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')

    {{-- SweetAlert Success --}}
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                timer: 2000,
                showConfirmButton: false
            });
        </script>
    @endif

</body>
</html>
