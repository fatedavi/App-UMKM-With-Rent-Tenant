@php
    $currentRoute = Route::currentRouteName();
    $isAdminRoute = Str::startsWith($currentRoute, 'admin.');
    $isPedagangRoute = Str::startsWith($currentRoute, 'pedagang.');
    $sidebarType = $isAdminRoute ? 'admin' : ($isPedagangRoute ? 'pedagang' : 'none');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'UMKM Medokan Ayu - Smart Economy')</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex flex-col">
        
        @if($sidebarType === 'none')
            @include('components.navbar-guest')
        @else
            @include('components.navbar-dashboard')
        @endif

        <div class="flex flex-1 relative">
            @if($sidebarType === 'admin')
                @include('components.sidebar-admin')
            @elseif($sidebarType === 'pedagang')
                @include('components.sidebar-pedagang')
            @endif

            <main class="{{ $sidebarType === 'none' ? 'flex-1' : 'flex-1 md:ml-64 w-full md:w-[calc(100%-16rem)] p-4 md:p-6 lg:p-10 overflow-x-hidden transition-all duration-300' }}">
                <div class="max-w-[1600px] mx-auto">
                    @yield('content')
                </div>
            </main>
        </div>

        @if($sidebarType === 'none' && !in_array($currentRoute, ['login', 'register']))
            @include('components.footer')
        @endif
    </div>
</body>
</html>
