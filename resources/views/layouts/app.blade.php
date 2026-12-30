<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'دليل كافيهات ومساحات العمل في قطاع غزة')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="min-h-screen flex flex-col">

    <!-- الشريط العلوي -->
    <header class="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="logo-badge">☕</div>
                <div>
                    <h1 class="text-lg sm:text-xl font-extrabold leading-tight" style="color: var(--espresso);">كافيهات غزة</h1>
                    <p class="text-xs font-semibold" style="color: var(--text-muted);">دليل الكافيهات ومساحات العمل</p>
                </div>
            </a>

            <nav class="flex flex-wrap items-center gap-1.5 bg-[#faf6f0] p-1.5 rounded-2xl border border-[#e5d8c8]">
                <a href="{{ route('home') }}" class="nav-pill {{ request()->routeIs('home', 'cafes.*') ? 'active' : '' }}">
                    <span>🏠</span><span>واجهة الزبون</span>
                </a>
                <a href="{{ route('owner.login') }}" class="nav-pill {{ request()->routeIs('owner.*') ? 'active' : '' }}">
                    <span>🏪</span><span>بوابة صاحب الكافيه</span>
                </a>
                <a href="{{ route('admin.login') }}" class="nav-pill {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                    <span>🔐</span><span>لوحة مدير النظام</span>
                </a>
            </nav>
        </div>
    </header>

    <!-- رسائل النجاح أو الخطأ -->
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 mt-4">
        @if(session('success'))
            <div class="p-3.5 rounded-2xl text-sm font-bold mb-2" style="background: var(--success-bg); color: var(--success); border: 1px solid #bbf7d0;">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-3.5 rounded-2xl text-sm font-bold mb-2" style="background: var(--danger-bg); color: var(--danger); border: 1px solid #fecaca;">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- محتوى الصفحة -->
    <div class="flex-1">
        @yield('content')
    </div>

    <!-- التذييل -->
    <footer class="mt-auto py-6 text-center text-sm border-t border-[#e5d8c8]" style="background: #fff; color: var(--text-muted);">
        <p class="font-semibold">☕ منصة كافيهات ومساحات العمل في قطاع غزة &copy; 2026 | جميع الحقوق محفوظة</p>
    </footer>

</body>
</html>