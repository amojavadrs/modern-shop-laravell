<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <script>(function(){if(localStorage.getItem('theme')==='dark'){document.documentElement.setAttribute('data-bs-theme','dark');}})();</script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'پنل مدیریت - فروشگاه مدرن')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">

    <style>
        #salesChart,
        #statusChart {
            display: block;
            width: 100%;
            min-height: 320px;
        }
    </style>

    @stack('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-3 border-bottom border-white border-opacity-25">
                    <h5 class="mb-0"><i class="bi bi-gear-fill me-2"></i>پنل مدیریت</h5>
                </div>
                <nav class="nav flex-column p-3">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2"></i> داشبورد
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                        <i class="bi bi-box-seam"></i> محصولات
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                        <i class="bi bi-tags"></i> دسته‌بندی‌ها
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                        <i class="bi bi-receipt"></i> سفارش‌ها
                        <span class="badge bg-danger" id="adminOrdersBadge" style="display: none;">0</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                        <i class="bi bi-people"></i> کاربران
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}" href="{{ route('admin.coupons.index') }}">
                        <i class="bi bi-ticket-perforated"></i> کدهای تخفیف
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.support.*') ? 'active' : '' }}" href="{{ route('admin.support.index') }}">
                        <i class="bi bi-chat-dots"></i> پیام‌های پشتیبانی
                        <span class="badge bg-danger" id="adminSupportBadge" style="display: none;">0</span>
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}" href="{{ route('admin.contacts.index') }}">
                        <i class="bi bi-envelope-paper"></i> پیام‌های فرم تماس
                        @php $unreadContacts = \App\Models\ContactMessage::where('is_read', false)->count(); @endphp
                        @if($unreadContacts > 0)
                            <span class="badge bg-warning text-dark">{{ $unreadContacts }}</span>
                        @endif
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}" href="{{ route('admin.reviews.index') }}">
                        <i class="bi bi-chat-square-text"></i> نظرات کاربران
                        @php $pend = \App\Models\Review::where('is_approved', false)->count(); @endphp
                        @if($pend > 0)
                            <span class="badge bg-warning text-dark">{{ $pend }}</span>
                        @endif
                    </a>
                    @if(auth()->id() === 1)
                        <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}">
                            <i class="bi bi-sliders"></i> تنظیمات سایت
                        </a>
                    @endif
                    <hr class="border-white border-opacity-25 my-3">
                    <a class="nav-link" href="{{ route('home') }}" target="_blank">
                        <i class="bi bi-shop"></i> مشاهده فروشگاه (تست)
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link text-start w-100 text-white text-decoration-none">
                            <i class="bi bi-box-arrow-right"></i> خروج
                        </button>
                    </form>
                </nav>
            </div>

            <div class="col-md-9 col-lg-10 p-0">
                <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4">
                    <div class="container-fluid">
                        <span class="navbar-text">خوش آمدید، <strong>{{ auth()->user()->name }}</strong></span>
                        <button type="button" class="btn btn-sm btn-outline-secondary theme-toggle ms-auto" onclick="toggleTheme()" title="تغییر تم">
                            <i class="bi bi-moon-stars-fill"></i>
                        </button>
                    </div>
                </nav>
                <div class="p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    @endif
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <script>
        window.ADMIN_ROUTES = {
            supportUnreadCount: "{{ route('admin.support.unreadCount') }}",
            ordersNewCount: "{{ route('admin.orders.newCount') }}"
        };
    </script>

    <script src="{{ asset('js/admin.js') }}"></script>

    @stack('scripts')
</body>
</html>