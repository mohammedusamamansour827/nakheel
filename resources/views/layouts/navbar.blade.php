<nav class="nk-nav" id="mainNav">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center justify-content-between w-100">

            <!-- Brand -->
            <a href="{{ route('home') }}" class="nk-brand">
                <div class="nk-emblem">🌴</div>
                <div>
                    <div class="nk-brand-name">عقارات النخيل</div>
                    <div class="nk-brand-tag">Nakheel Compound · التجمع الأول</div>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <ul class="nk-nav-links d-none d-lg-flex">
    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">الرئيسية</a></li>
    <li><a href="{{ route('properties.index', ['purpose' => 'sale']) }}">للبيع</a></li>
    <li><a href="{{ route('properties.index', ['purpose' => 'rent']) }}">للإيجار</a></li>
    <li><a href="{{ route('compare.index') }}">
        مقارنة الوحدات
        @php $compareCount = count(session('compare_ids', [])) @endphp
        @if($compareCount > 0)
            <span class="nk-badge">{{ $compareCount }}</span>
        @endif
    </a></li>
    <li><a href="{{ route('price.intelligence') }}">تحليل الأسعار</a></li>
</ul>

            <!-- Right Actions -->
            <div class="d-flex align-items-center gap-2">
                <!-- Language Switcher -->
                <a href="{{ route('lang.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}"
                   class="nk-btn-lang">
                    {{ app()->getLocale() === 'ar' ? 'EN' : 'ع' }}
                </a>

                @auth
                    <!-- Favorites -->
                    <a href="{{ route('favorites.index') }}" class="nk-icon-btn d-none d-md-flex">
                        <i class="bi bi-heart"></i>
                    </a>
                    <!-- Alerts -->
                    <a href="{{ route('alerts.index') }}" class="nk-icon-btn d-none d-md-flex">
                        <i class="bi bi-bell"></i>
                    </a>
                    <!-- User Dropdown -->
                    <div class="dropdown">
                        <button class="nk-user-btn dropdown-toggle" data-bs-toggle="dropdown">
                            <span class="nk-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span>
                            <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end nk-dropdown">
                            @if(auth()->user()->is_admin)
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>لوحة الإدارة</a></li>
                                <li><hr class="dropdown-divider"></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('favorites.index') }}"><i class="bi bi-heart me-2"></i>المفضلة</a></li>
                            <li><a class="dropdown-item" href="{{ route('alerts.index') }}"><i class="bi bi-bell me-2"></i>تنبيهاتي</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>الملف الشخصي</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>تسجيل الخروج</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="nk-btn-outline">دخول</a>
                    <a href="{{ route('register') }}" class="nk-btn-gold">سجّل الآن</a>
                @endauth

                <!-- Mobile Hamburger -->
                <button class="nk-hamburger d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Offcanvas -->
<div class="offcanvas offcanvas-end nk-offcanvas" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header">
        <div class="nk-brand">
            <div class="nk-emblem">🌴</div>
            <div class="nk-brand-name">عقارات النخيل</div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="nk-mobile-links">
    <li><a href="{{ route('home') }}"><i class="bi bi-house me-2"></i>الرئيسية</a></li>
    <li><a href="{{ route('properties.index', ['purpose' => 'sale']) }}"><i class="bi bi-tag me-2"></i>للبيع</a></li>
    <li><a href="{{ route('properties.index', ['purpose' => 'rent']) }}"><i class="bi bi-key me-2"></i>للإيجار</a></li>
    <li><a href="{{ route('compare.index') }}"><i class="bi bi-bar-chart me-2"></i>مقارنة الوحدات</a></li>
    <li><a href="{{ route('price.intelligence') }}"><i class="bi bi-graph-up me-2"></i>تحليل الأسعار</a></li>
    @auth
        <li><a href="{{ route('favorites.index') }}"><i class="bi bi-heart me-2"></i>المفضلة</a></li>
        <li><a href="{{ route('alerts.index') }}"><i class="bi bi-bell me-2"></i>تنبيهاتي</a></li>
        @if(auth()->user()->is_admin)
            <li><a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>لوحة الإدارة</a></li>
        @endif
    @else
        <li><a href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-2"></i>دخول</a></li>
        <li><a href="{{ route('register') }}"><i class="bi bi-person-plus me-2"></i>سجّل الآن</a></li>
    @endauth
</ul>
    </div>
</div>
