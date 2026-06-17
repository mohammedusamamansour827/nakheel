<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة الإدارة') — عقارات النخيل</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/nakheel.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">

<!-- Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-brand">
        <div class="nk-emblem" style="width:36px;height:36px;font-size:1.1rem">🌴</div>
        <div>
            <div style="font-weight:800;font-size:0.9rem;color:#E8C97A">عقارات النخيل</div>
            <div style="font-size:0.65rem;color:#8A8070">لوحة الإدارة</div>
        </div>
    </div>

    <nav class="admin-nav">
        <div class="admin-nav-label">الرئيسية</div>
        <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> لوحة التحكم
        </a>
        <a href="{{ route('home') }}" class="admin-nav-link" target="_blank">
            <i class="bi bi-house"></i> الموقع الرئيسي
        </a>

        <div class="admin-nav-label mt-3">إدارة المحتوى</div>
        <a href="{{ route('admin.properties.index') }}" class="admin-nav-link {{ request()->routeIs('admin.properties.*') ? 'active' : '' }}">
            <i class="bi bi-building"></i> العقارات
        </a>
        <a href="{{ route('admin.properties.create') }}" class="admin-nav-link">
            <i class="bi bi-plus-circle"></i> إضافة عقار
        </a>
        <a href="{{ route('admin.users.index') }}" class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> المستخدمون
        </a>

        <div class="admin-nav-label mt-3">الحساب</div>
        <a href="{{ route('profile.edit') }}" class="admin-nav-link">
            <i class="bi bi-person"></i> ملفي الشخصي
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="admin-nav-link w-100 text-start" style="background:transparent;border:none;color:#A89E88">
                <i class="bi bi-box-arrow-right"></i> تسجيل الخروج
            </button>
        </form>
    </nav>
</aside>

<!-- Main -->
<div class="admin-main">
    <!-- Top Bar -->
    <header class="admin-topbar">
        <button class="admin-menu-toggle d-lg-none" onclick="document.getElementById('adminSidebar').classList.toggle('open')">
            <i class="bi bi-list"></i>
        </button>
        <div class="ms-auto d-flex align-items-center gap-3">
            @if(session('success'))
                <div class="text-success small"><i class="bi bi-check-circle me-1"></i>{{ session('success') }}</div>
            @endif
            <span class="text-muted small">مرحباً، {{ auth()->user()->name }}</span>
            <div class="nk-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</div>
        </div>
    </header>

    <!-- Content -->
    <div class="admin-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>
