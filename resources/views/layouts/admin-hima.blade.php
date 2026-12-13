<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin HIMA') · TEL-COMPT</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- CSS tambahan khusus per halaman --}}
    @stack('styles')
    @include('partials.admin-hima-workspace-styles')
    @include('partials.workspace-typography')
    @include('partials.static-text-cursor')
</head>
<body class="admin-hima">

@php
    // Menu navigasi sidebar. 'match' = pola URL agar menu otomatis aktif.
    // Sesuaikan 'href' & 'match' dengan route di routes/web.php kamu.
    $menus = [
        [
            'label' => 'Dasbor',
            'href'  => route('admin.dashboard'),
            'match' => 'admin-hima/dashboard*',
            'icon'  => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        ],
        [
            'label' => 'Kelola Lomba',
            'href'  => route('admin.lomba.index'),
            'match' => 'admin-hima/lomba*',
            'icon'  => '<path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>',
        ],
        [
            'label' => 'Tinjau Usulan',
            'href'  => route('admin.usulan.index'),
            'match' => 'admin-hima/usulan*',
            'icon'  => '<path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/>',
        ],
        [
            'label' => 'Verifikasi & Arsip',
            'href'  => route('admin.verifikasi.index'),
            'match' => 'admin-hima/verifikasi*',
            'icon'  => '<path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><path d="M14 2v6h6"/><path d="M12 18v-6"/><path d="M9 15h6"/>',
        ],
        [
            'label' => 'Kelola Konten',
            'href'  => route('admin.konten.index'),
            'match' => 'admin-hima/konten*',
            'icon'  => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
        ],
        [
            'label' => 'Notifikasi',
            'href'  => route('admin-hima.notifikasi.index'),
            'match' => 'admin-hima/notifikasi*',
            'icon'  => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        ],
    ];

    // Data user (fallback jika belum ada auth)
    $userName   = auth()->user()->name ?? 'Admin HIMA';
    $initials   = collect(explode(' ', trim($userName)))
                    ->filter()
                    ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                    ->take(2)
                    ->implode('') ?: 'HM';

    // Jumlah notifikasi belum dibaca (kirim dari controller / view composer jika ada)
    $unread = $unreadNotifications ?? 0;
@endphp

<div class="overlay" id="overlay" aria-hidden="true"></div>

{{-- ===================== SIDEBAR ===================== --}}
<aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
    <div class="brand">
        <div class="brand-name">TEL-COMPT</div>
        <div class="brand-sub">Telkom University</div>
    </div>

    <div class="role-badge">Admin HIMA</div>

    <nav class="nav" aria-label="Menu utama Admin HIMA">
        @foreach ($menus as $menu)
            <a href="{{ $menu['href'] }}"
               class="nav-link {{ request()->is($menu['match']) ? 'active' : '' }}"
               @if (request()->is($menu['match'])) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true">{!! $menu['icon'] !!}</svg>
                <span>{{ $menu['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="sidebar-footer">
        <div class="name">Pengelola HIMA</div>
        <div class="meta">
            Sistem Informasi ·
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" class="logout-btn" onclick="return confirm('Yakin ingin keluar?')">Keluar</button>
            </form>
        </div>
    </div>
</aside>

{{-- ===================== MAIN ===================== --}}
<div class="main">

    {{-- Topbar --}}
    <header class="topbar">
        <div class="topbar-left">
            <button type="button" class="menu-toggle" id="menuToggle" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="topbar-title">@yield('page_title', 'Dasbor')</h1>
        </div>

        <div class="topbar-right">
            <a href="{{ route('admin-hima.notifikasi.index') }}" class="bell" aria-label="Notifikasi{{ $unread ? ' ('.$unread.' belum dibaca)' : '' }}">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/>
                    <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/>
                </svg>
                @if ($unread > 0)
                    <span class="dot">{{ $unread > 99 ? '99+' : $unread }}</span>
                @endif
            </a>

            <div class="profile">
                <span class="profile-name">{{ $userName }}</span>
                <span class="avatar" aria-hidden="true">{{ $initials }}</span>
            </div>
        </div>
    </header>

    {{-- Isi halaman (berubah-ubah per halaman) --}}
    <main class="content">
        @if (session('success'))
            <div class="flash success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="flash error" role="alert">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    (function () {
        var body = document.body;
        var toggle = document.getElementById('menuToggle');
        var overlay = document.getElementById('overlay');

        function setOpen(open) {
            body.classList.toggle('sidebar-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        toggle.addEventListener('click', function () {
            setOpen(!body.classList.contains('sidebar-open'));
        });
        overlay.addEventListener('click', function () { setOpen(false); });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setOpen(false);
        });
    })();
</script>

{{-- JS tambahan khusus per halaman --}}
@stack('scripts')
</body>
</html>
