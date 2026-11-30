<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') · BLII-TTO</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}">
    <link rel="stylesheet" href="{{ asset('admin.css') }}">
</head>
<body class="admin-body page-loaded">
@auth
    <div class="admin-shell">
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="admin-sidebar-head">
                <a href="{{ route('admin.dashboard') }}" class="admin-sidebar-brand">
                    <span class="admin-sidebar-crest"><img src="{{ asset('uop-logo-transparent.png') }}" alt=""></span>
                    <span class="admin-sidebar-wordmark">
                        <span class="admin-sidebar-kicker">University of Peradeniya</span>
                        <span class="admin-sidebar-title">BLII-TTO <strong>Admin</strong></span>
                    </span>
                </a>
            </div>

            <nav class="admin-sidebar-nav" aria-label="Primary">
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.news.index') }}" class="admin-nav-item {{ request()->routeIs('admin.news.*') ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 6.5A2.5 2.5 0 0 1 6.5 4H19a1 1 0 0 1 1 1v11a1 1 0 0 1-1 1H6.5A2.5 2.5 0 0 1 4 14.5v-8Z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
                    <span>News</span>
                </a>
                <a href="{{ route('admin.announcements.index') }}" class="admin-nav-item {{ request()->routeIs('admin.announcements.*') ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 8a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v6l-3-1.5L8 14V8Z"/><path d="M14 9h3a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-3"/><path d="M6 18h10"/></svg>
                    <span>Announcements</span>
                </a>
                <a href="{{ route('admin.messages.index') }}" class="admin-nav-item {{ request()->routeIs('admin.messages.*') ? 'is-active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H8l-4 4V6Z"/></svg>
                    <span>Messages</span>
                    @if (($adminUnreadCount ?? 0) > 0)
                        <span class="admin-nav-badge">{{ $adminUnreadCount > 99 ? '99+' : $adminUnreadCount }}</span>
                    @endif
                </a>
            </nav>

            <div class="admin-sidebar-foot">
                <a href="{{ route('home') }}" class="admin-sidebar-link" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1.5 1.5"/><path d="M14 11a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1.5-1.5"/></svg>
                    View site
                </a>
                <div class="admin-sidebar-user">
                    <span class="admin-sidebar-avatar" aria-hidden="true">{{ strtoupper(mb_substr(auth()->user()->email, 0, 1)) }}</span>
                    <span class="admin-sidebar-email" title="{{ auth()->user()->email }}">{{ auth()->user()->email }}</span>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="admin-sidebar-logout">Log out</button>
                </form>
            </div>
        </aside>

        <div class="admin-main-wrap">
            <header class="admin-topbar">
                <button type="button" class="admin-menu-btn" id="adminMenuBtn" aria-expanded="false" aria-controls="adminSidebar" aria-label="Open navigation">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <div class="admin-topbar-title">
                    <h1 class="admin-page-title">@yield('title', 'Admin')</h1>
                    @hasSection('subtitle')
                        <p class="admin-page-subtitle">@yield('subtitle')</p>
                    @endif
                </div>
                <div class="admin-topbar-actions">
                    @yield('topbar_actions')
                </div>
            </header>

            <main class="admin-main">
                <div class="admin-content">
                    @if (session('status'))
                        <div class="admin-flash" role="status">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    <script>
        (() => {
            const btn = document.getElementById('adminMenuBtn');
            const sidebar = document.getElementById('adminSidebar');
            if (!btn || !sidebar) return;
            btn.addEventListener('click', () => {
                const open = sidebar.classList.toggle('is-open');
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
            document.addEventListener('click', (e) => {
                if (window.innerWidth > 900) return;
                if (!sidebar.classList.contains('is-open')) return;
                if (sidebar.contains(e.target) || btn.contains(e.target)) return;
                sidebar.classList.remove('is-open');
                btn.setAttribute('aria-expanded', 'false');
            });
        })();
    </script>
@else
    <main class="@yield('main_class', 'admin-main')">
        <div class="container">
            @if (session('status'))
                <div class="admin-flash" role="status">{{ session('status') }}</div>
            @endif
            @yield('content')
        </div>
    </main>
@endauth
</body>
</html>
