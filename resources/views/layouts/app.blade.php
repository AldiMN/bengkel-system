<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BengkelPro') – Sistem Manajemen Bengkel</title>

    <!-- Fonts + Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- App CSS -->
    <link rel="stylesheet" href="{{ asset('css/bengkel.css') }}">

    @stack('styles')
</head>
<body>

<!-- ══════════════════════════════════════════
     TOPBAR
══════════════════════════════════════════ -->
<header class="topbar">
    <div class="topbar-brand">
        <div class="brand-icon">
            <svg viewBox="0 0 24 24"><path d="M13.5 2c-5.25 0-9.5 4.25-9.5 9.5 0 2.56 1.02 4.88 2.67 6.56L4 22h18l-2.67-3.94A9.45 9.45 0 0 0 22 11.5C22 6.25 17.75 2 12.5 2H13.5z"/></svg>
        </div>
        <div>
            <div class="brand-name">MR_011</div>
        </div>
    </div>

    <div class="topbar-right">
        <!-- Notifikasi -->
        <button class="topbar-icon-btn" title="Notifikasi">
            <i class="fa-regular fa-bell" style="font-size:15px;"></i>
            <span class="notif-dot"></span>
        </button>

        <!-- Pengaturan -->


        <!-- User Dropdown -->
        <div class="nav-dropdown" style="position:relative;">
            <div class="topbar-user">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <span class="user-name">{{ auth()->user()->name }}</span>
                <span class="user-caret"><i class="fa-solid fa-chevron-down" style="font-size:9px;"></i></span>
            </div>
            <div class="dropdown-menu" style="right:0;left:auto;min-width:160px;">
                <a href="#" class="dropdown-item">
                    <i class="fa-solid fa-user" style="width:14px;color:var(--text-muted);"></i>
                    Profil Saya
                </a>
                <div style="border-top:.5px solid var(--border);"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item" style="width:100%;border:none;background:none;text-align:left;">
                        <i class="fa-solid fa-right-from-bracket" style="width:14px;color:var(--red);"></i>
                        <span style="color:var(--red);">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<!-- ══════════════════════════════════════════
     NAVBAR MERAH
══════════════════════════════════════════ -->
<nav class="navbar">
    <!-- Dashboard -->
    <a href="{{ route('dashboard') }}"
       class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22" fill="none" stroke="white" stroke-width="2"/></svg>
        Dashboard
    </a>

    <div class="nav-divider"></div>

    <!-- Jadwal -->
    <a href="#" class="nav-item {{ request()->routeIs('jadwal*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2" fill="none" stroke="currentColor" stroke-width="2"/><line x1="16" y1="2" x2="16" y2="6" stroke="currentColor" stroke-width="2"/><line x1="8" y1="2" x2="8" y2="6" stroke="currentColor" stroke-width="2"/><line x1="3" y1="10" x2="21" y2="10" stroke="currentColor" stroke-width="1.5"/></svg>
        Jadwal
    </a>

    <!-- Laporan Dropdown -->
    <div class="nav-dropdown">
        <div class="nav-item {{ request()->routeIs('laporan*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" fill="none" stroke="currentColor" stroke-width="2"/><polyline points="14 2 14 8 20 8" fill="none" stroke="currentColor" stroke-width="2"/><line x1="16" y1="13" x2="8" y2="13" stroke="currentColor" stroke-width="1.5"/><line x1="16" y1="17" x2="8" y2="17" stroke="currentColor" stroke-width="1.5"/></svg>
            Laporan <span class="caret"><i class="fa-solid fa-chevron-down" style="font-size:9px;"></i></span>
        </div>
        <div class="dropdown-menu">
            <a href="#" class="dropdown-item">
                <i class="fa-solid fa-calendar-day" style="width:14px;color:var(--red);"></i>
                Laporan Harian
            </a>
            <a href="#" class="dropdown-item">
                <i class="fa-solid fa-calendar-alt" style="width:14px;color:var(--red);"></i>
                Laporan Bulanan
            </a>
        </div>
    </div>

    <!-- Keuangan Dropdown -->
    <div class="nav-dropdown">
        <div class="nav-item {{ request()->routeIs('keuangan*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23" stroke="currentColor" stroke-width="2"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" fill="none" stroke="currentColor" stroke-width="2"/></svg>
            Keuangan <span class="caret"><i class="fa-solid fa-chevron-down" style="font-size:9px;"></i></span>
        </div>
        <div class="dropdown-menu">
            <a href="#" class="dropdown-item">
                <i class="fa-solid fa-file-invoice" style="width:14px;color:var(--red);"></i>
                Invoice Pelanggan
            </a>
            <a href="#" class="dropdown-item">
                <i class="fa-solid fa-hand-holding-dollar" style="width:14px;color:var(--red);"></i>
                Komisi Mekanik
            </a>
        </div>
    </div>

    <!-- Sparepart (toggle dari settings) -->
    @if(DB::table('settings')->where('key','modul_sparepart')->value('value') == '1')
    <a href="#" class="nav-item {{ request()->routeIs('sparepart*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Sparepart
    </a>
    @endif

    <!-- Mekanik (toggle dari settings) -->
    @if(DB::table('settings')->where('key','modul_mekanik')->value('value') == '1')
    <a href="#" class="nav-item {{ request()->routeIs('mekanik*') ? 'active' : '' }}">
        <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="9" cy="7" r="4" fill="none" stroke="currentColor" stroke-width="2"/><path d="M23 21v-2a4 4 0 0 0-3-3.87" fill="none" stroke="currentColor" stroke-width="2"/><path d="M16 3.13a4 4 0 0 1 0 7.75" fill="none" stroke="currentColor" stroke-width="2"/></svg>
        Mekanik
    </a>
    @endif

    <div class="nav-spacer"></div>

    <!-- Pengaturan -->
    <a href="#" class="nav-item" title="Pengaturan">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="2"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" fill="none" stroke="currentColor" stroke-width="2"/></svg>
    </a>
</nav>

<!-- ══════════════════════════════════════════
     BREADCRUMB
══════════════════════════════════════════ -->
<div class="breadcrumb-bar">
    <div class="page-title">@yield('page-title', 'Dashboard')</div>
    <div class="breadcrumb">
        <i class="fa-solid fa-house" style="font-size:12px;"></i>
        <span class="bc-sep">&rsaquo;</span>
        @yield('breadcrumb', '<span class="bc-active">Dashboard</span>')
    </div>
</div>

<!-- ══════════════════════════════════════════
     FLASH MESSAGE
══════════════════════════════════════════ -->
@if(session('success'))
<div style="padding:0 24px;margin-top:12px;">
    <div class="alert alert-success">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}
    </div>
</div>
@endif

<!-- ══════════════════════════════════════════
     KONTEN HALAMAN
══════════════════════════════════════════ -->
<main class="main-content">
    @yield('content')
</main>

<!-- ══════════════════════════════════════════
     FOOTER
══════════════════════════════════════════ -->
<footer style="text-align:center;padding:16px;font-size:11px;color:var(--text-muted);border-top:1px solid var(--border);background:var(--white);margin-top:24px;">
    &copy; {{ date('Y') }} BengkelPro &mdash; Sistem Informasi Manajemen Bengkel Motor
</footer>

<!-- ── Scripts ─────────────────────────────────────────────── -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>
