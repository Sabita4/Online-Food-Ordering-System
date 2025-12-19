<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />
</head>

<body class="font-sans antialiased bg-gray-50">
    @include('layouts.alert')

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div id="sidebar"
            class="fixed md:relative top-0 left-0 w-64 bg-yellow-100 shadow-md z-30 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out md:h-full h-screen">
            <div class="flex items-center justify-between px-4 py-5 md:justify-center">
                <h2 class="text-lg font-bold">LOGO</h2>
                <!-- Close button (mobile only) -->
                <button onclick="toggleSidebar()" class="md:hidden text-2xl">
                    <i class="ri-close-line"></i>
                </button>
            </div>
            <nav class="space-y-1 px-2">
                <a href="/dashboard" class="block px-3 py-2 hover:bg-gray-300 rounded"><i
                        class="ri-dashboard-horizontal-line"></i> Dashboard</a>
                <a href="/categories" class="block px-3 py-2 hover:bg-gray-300 rounded"><i
                        class="ri-menu-search-fill"></i> Categories</a>
                <a href="/food" class="block px-3 py-2 hover:bg-gray-300 rounded"><i class="ri-restaurant-2-fill"></i>
                    Food</a>
                <a href="{{ route('orders.index') }}" class="block px-3 py-2 hover:bg-gray-300 rounded"><i
                        class="ri-order-play-fill"></i> Orders</a>
                <a href="{{ route('reviews.index') }}"
                    class="block px-3 py-2 hover:bg-gray-300 rounded border-b border-gray-300"><i
                        class="ri-star-smile-line"></i> Reviews</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="block w-full text-left px-3 py-2 hover:bg-gray-300 rounded"><i
                            class="ri-logout-circle-r-fill"></i> Logout</button>
                </form>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-y-auto">
            <!-- Topbar -->
            <div class="md:hidden p-4 bg-yellow-100 shadow flex items-center justify-between">
                <h2 class="text-lg font-semibold">Dashboard</h2>
                <button onclick="toggleSidebar()" class="text-2xl">
                    <i class="ri-menu-line"></i>
                </button>
            </div>

            <!-- Page content -->
            <main class="p-4">
                <h2 class="font-bold text-2xl">@yield('title')</h2>
                <hr class="mt-2 mb-4 h-1 bg-gray-400">
                <div>@yield('content')</div>
            </main>
        </div>
    </div>
    {{-- //recommendation content --}}

    </div>
    </div>


    <!-- Toggle sidebar JS -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x
