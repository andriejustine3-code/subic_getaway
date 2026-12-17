<!DoCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | Subic Getaway</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">

<div class="admin-shell">
    <aside class="admin-sidebar" id="adminSidebar">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}">
            <span class="admin-brand-mark"><img src="{{ asset('images/logo-mark.png') }}" alt="Subic Getaway logo"></span>
            <span>
                <strong>Subic Getaway</strong>
                <small>Admin Panel</small>
            </span>
        </a>

        <nav class="admin-nav" aria-label="Admin navigation">
            <span class="admin-nav-label">Manage</span>

            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.hotels.index') }}" class="{{ request()->routeIs('admin.hotels.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 21V8l8-5 8 5v13h-6v-6h-4v6z"/></svg>
                <span>Hotels</span>
            </a>

            <a href="{{ route('admin.bookings.index') }}" class="{{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 2v3M17 2v3M3.5 9h17M5 4h14a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/></svg>
                <span>Bookings</span>
                @if ($pendingBookings)
                    <span class="nav-count">{{ $pendingBookings }}</span>
                @endif
            </a>

            <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18v14H3zM3 6l9 7 9-7"/></svg>
                <span>Messages</span>
                @if ($unreadMessages)
                    <span class="nav-count nav-count-gold">{{ $unreadMessages }}</span>
                @endif
            </a>
        </nav>

        <div class="admin-sidebar-foot">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="admin-view-site">
                Visit website <span aria-hidden="true">â†-</span>
            </a>
            <div class="admin-signed-in">
                <span class="admin-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>Administrator</small>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="admin-signout">Sign out</button>
            </form>
        </div>
    </aside>

    <div class="admin-backdrop" data-admin-backdrop></div>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="admin-topbar-left">
                <button class="admin-menu-toggle" type="button" aria-label="Toggle sidebar" data-admin-toggle>
                    <span></span><span></span><span></span>
                </button>
                <div>
                    <h1>@yield('heading', 'Dashboard')</h1>
                    @hasSection('subheading')
                        <p>@yield('subheading')</p>
                    @endif
                </div>
            </div>
            <div class="admin-topbar-right">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="admin-topbar-link">View site</a>
                <span class="admin-avatar admin-avatar-sm">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            </div>
        </header>

        <main class="admin-content">
            @include('admin.partials.flash')
            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>













