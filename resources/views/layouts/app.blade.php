<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TugasKu') - TugasKu</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @php
        $currentUser = auth()->user();
        $isAdmin = $currentUser && strtolower((string) $currentUser->role) === 'admin';
    @endphp

    <header class="navbar">
        <div class="container navbar-inner">
            <div class="navbar-left">
                <a href="{{ route('tugas.index') }}" class="navbar-brand">
                    <span class="navbar-brand-mark" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="9 11 12 14 22 4"></polyline>
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                        </svg>
                    </span>
                    <span>TugasKu</span>
                </a>

                <nav aria-label="Navigasi utama">
                    <ul class="navbar-menu">
                        <li>
                            <a href="{{ route('tugas.index') }}"
                               class="navbar-link"
                               @if(request()->routeIs('tugas.*')) aria-current="page" @endif>
                                {{ $isAdmin ? 'Semua Tugas' : 'Tugas Saya' }}
                            </a>
                        </li>
                        @if($isAdmin)
                            <li>
                                <a href="{{ route('admin.pengguna.index') }}"
                                   class="navbar-link"
                                   @if(request()->routeIs('admin.pengguna.*')) aria-current="page" @endif>
                                    Kelola Pengguna
                                </a>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>

            @if($currentUser)
                <div class="navbar-user">
                    <div class="navbar-user-info">
                        <span>{{ $currentUser->name }}</span>
                        <span class="badge {{ $isAdmin ? 'badge-role-admin' : 'badge-role-user' }}">
                            {{ ucfirst(strtolower((string) $currentUser->role)) }}
                        </span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" class="inline-form">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
                    </form>
                </div>
            @endif
        </div>
    </header>

    <main class="container main-content">
        @if(session('success'))
            <div class="alert alert-success" role="status">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error" role="alert">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
