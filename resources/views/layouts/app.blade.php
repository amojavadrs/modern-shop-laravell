<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <script>(function(){if(localStorage.getItem('theme')==='dark'){document.documentElement.setAttribute('data-bs-theme','dark');}})();</script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'فروشگاه مدرن')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components.css') }}">
    
    @stack('styles')
</head>
<body>
    @php $announcement = trim(\App\Models\Setting::get('announcement', '') ?? ''); @endphp
    @if($announcement !== '')
    <div class="announcement-bar bg-dark text-white py-2 overflow-hidden" dir="rtl">
        <div class="announcement-track" id="announcementTrack">
            <span class="announcement-item mx-4 small">{{ $announcement }}</span>
        </div>
    </div>
    @endif

    @include('partials.header')
    
    <main>
        @yield('content')
    </main>
    
    @include('partials.footer')
    
    @auth
        @if(auth()->user()->role !== 'admin')
            @include('partials.chat-widget')
        @endif
    @else
        @include('partials.guest-chat-button')
    @endauth
    
    <button id="scrollTopBtn" class="btn btn-primary position-fixed shadow" style="bottom: 30px; left: 30px;">
        <i class="bi bi-arrow-up"></i>
    </button>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    @stack('scripts')

    <script src="{{ asset('js/partner.js') }}"></script>
</body>
</html>