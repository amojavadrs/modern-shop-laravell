<header class="main-header">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light px-0">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-bag-heart-fill me-2"></i>
                فروشگاه مدرن
            </a>

            @php
                $mainCartCount = 0;
                if (auth()->check()) {
                    $cart = auth()->user()->cart;
                    if ($cart) $mainCartCount = $cart->items()->sum('quantity');
                } else {
                    $sessionId = session()->getId();
                    if ($sessionId) {
                        $cart = \App\Models\Cart::where('session_id', $sessionId)->first();
                        if ($cart) $mainCartCount = $cart->items()->sum('quantity');
                    }
                }
                $partnerCart = json_decode(session('partner_cart', '[]'), true);
                $partnerCartCount = 0;
                if (is_array($partnerCart)) {
                    foreach ($partnerCart as $item) {
                        $partnerCartCount += (int) ($item['quantity'] ?? 1);
                    }
                }
                $totalCartCount = $mainCartCount + $partnerCartCount;
            @endphp

            <div class="navbar-nav-mobile-actions d-flex d-lg-none">
                <button type="button" class="btn btn-sm btn-outline-secondary theme-toggle" onclick="toggleTheme()" title="تغییر تم">
                    <i class="bi bi-moon-stars-fill"></i>
                </button>
                <a class="cart-link" href="{{ route('cart.index') }}" title="سبد خرید">
                    <i class="bi bi-cart3 fs-5"></i>
                    <span class="cart-badge" id="main-cart-badge" style="{{ $totalCartCount > 0 ? '' : 'display: none;' }}">
                        {{ $totalCartCount }}
                    </span>
                </a>
                @auth
                    <a class="cart-link" href="{{ route('profile.index') }}" title="پروفایل">
                        <img src="{{ \App\Helpers\UserHelper::avatar(auth()->user(), 28) }}"
                             alt="{{ auth()->user()->name }}"
                             class="user-avatar" style="width:28px;height:28px;">
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary px-2" title="ورود">
                        <i class="bi bi-box-arrow-in-right"></i>
                    </a>
                @endauth
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                        data-bs-target="#mainNavbar" aria-controls="mainNavbar"
                        aria-expanded="false" aria-label="منو">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-lg-4 mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="bi bi-house-door me-1"></i>خانه
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                            <i class="bi bi-grid me-1"></i>محصولات
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                            <i class="bi bi-headset me-1"></i>تماس با ما
                        </a>
                    </li>
                </ul>

                <form class="search-box my-2 my-lg-0 flex-grow-1 flex-lg-grow-0 mx-lg-auto"
                      action="{{ route('products.index') }}" method="GET" id="searchForm">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" id="searchInput"
                               placeholder="جستجوی محصول..." value="{{ request('search') }}"
                               autocomplete="off">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div id="searchSuggestions" class="search-suggestions" style="display: none;"></div>
                </form>

                <ul class="navbar-nav align-items-lg-center ms-lg-auto">
                    <li class="nav-item d-none d-lg-block">
                        <button type="button" class="btn btn-sm btn-outline-secondary theme-toggle" onclick="toggleTheme()" title="تغییر تم">
                            <i class="bi bi-moon-stars-fill"></i>
                        </button>
                    </li>

                    <li class="nav-item d-none d-lg-block">
                        <a class="cart-link" href="{{ route('cart.index') }}" title="سبد خرید">
                            <i class="bi bi-cart3 fs-5"></i>
                            <span class="cart-badge" style="{{ $totalCartCount > 0 ? '' : 'display: none;' }}">
                                {{ $totalCartCount }}
                            </span>
                        </a>
                    </li>

                    @auth
                        <li class="nav-item dropdown ms-lg-2 d-none d-lg-block">
                            <a class="nav-link dropdown-toggle d-flex align-items-center py-2"
                               href="#" data-bs-toggle="dropdown">
                                <img src="{{ \App\Helpers\UserHelper::avatar(auth()->user(), 32) }}"
                                     alt="{{ auth()->user()->name }}"
                                     class="user-avatar">
                                <span class="me-2">{{ auth()->user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                @if(auth()->user()->role === 'admin')
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                        <i class="bi bi-speedometer2 me-2 text-primary"></i>پنل مدیریت
                                    </a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('profile.index') }}">
                                    <i class="bi bi-person me-2"></i>پروفایل من
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('wishlist.index') }}">
                                    <i class="bi bi-heart me-2 text-danger"></i>علاقه‌مندی‌های من
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}">
                                    <i class="bi bi-bag-check me-2"></i>سفارش‌های من
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>خروج
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>

                        <li class="d-lg-none mt-3 pt-3 border-top w-100">
                            <div class="mobile-menu-links">
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}">
                                        <i class="bi bi-speedometer2 me-2 text-primary"></i>پنل مدیریت
                                    </a>
                                @endif
                                <a href="{{ route('profile.index') }}">
                                    <i class="bi bi-person me-2"></i>پروفایل من
                                </a>
                                <a href="{{ route('wishlist.index') }}">
                                    <i class="bi bi-heart me-2 text-danger"></i>علاقه‌مندی‌های من
                                </a>
                                <a href="{{ route('orders.index') }}">
                                    <i class="bi bi-bag-check me-2"></i>سفارش‌های من
                                </a>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>خروج
                                    </button>
                                </form>
                            </div>
                        </li>
                    @else
                        <li class="nav-item d-none d-lg-flex align-items-center gap-2 ms-lg-2">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i>ورود
                            </a>
                            <a class="btn btn-primary btn-sm px-3" href="{{ route('register') }}">
                                <i class="bi bi-person-plus me-1"></i>ثبت‌نام
                            </a>
                        </li>
                        <li class="d-lg-none mt-3 pt-3 border-top d-flex gap-2 w-100">
                            <a class="btn btn-outline-primary flex-grow-1" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i>ورود
                            </a>
                            <a class="btn btn-primary flex-grow-1" href="{{ route('register') }}">
                                <i class="bi bi-person-plus me-1"></i>ثبت‌نام
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </nav>
    </div>
</header>