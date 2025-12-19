<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Online Food Ordering Website</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />
</head>

<body>
    @include('layouts.alert')
    @php
        $categories = \App\Models\Category::orderBy('order', 'asc')->get();
    @endphp
    <div class="flex gap-3 justify-end items-center text-sm bg-gray-500 text-white py-2 px-12">
        @auth
            <a href="">Hi, {{ auth()->user()->name }}</a>
            <a href="{{ route('mycart') }}" class="text-white relative"><i class="ri-shopping-cart-fill"></i>
                <span class="absolute -top-2 -right-3 bg-yellow-500 text-black rounded-full px-1 text-xs">
                    {{ auth()->user()->carts->count() }}
                </span>
            </a>
            <a href="{{ route('myorders') }}">My Orders</a>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-white">Logout</button>
            </form>
        @else
            <a href="/login">Login</a>
        @endauth
    </div>
    <nav class="flex justify-between items-center py-3 px-12 bg-gray-800 text-white">
        <h1 class="font-bold text-lg"> मिठो </h1>
        <form action="{{ route('search') }}">
            <input type="search" name="query" id="" placeholder="Search products"
                class="px-3 py-2 text-black rounded min-w-[300px]" value="{{ request('query') }}">
            <button type="submit"
                class="bg-white text-blue-600 px-4 py-2 rounded hover:bg-gray-200 transition duration-200">
                search
            </button>
        </form>
        <div class="flex gap-3">
            <a href="/">Home</a>


            @foreach ($categories as $category)
                <a href="{{ route('categoryfood', $category->id) }}">{{ $category->name }}</a>
            @endforeach
        </div>
    </nav>
    </div>
    <br>
    @yield('recommendation')
    @yield('content')

    <footer class="bg-gray-800 text-white p-6 mt-5">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="font-bold text-lg mb-3">मिठो</h3>
                <p class="text-sm">Your favourite online food ordering platform, delivering delicious meals right to
                    your
                    door.</p>
            </div>
            <div>
                <h3 class="font-bold text-lg mb-3">Quick Links</h3>
                <ul class="text-sm space-y-2">
                    <li><a href="/" class="hover:text-yellow-400 transition duration-200">Home</a></li>
                    <li><a href="{{ route('myorders') }}" class="hover:text-yellow-400 transition duration-200">My
                            Orders</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-yellow-400 transition duration-200">Contact
                            Us</a></li>
                </ul>
            </div>
            <div>
               <a href="{{ route('about') }}" class="hover:text-yellow-400 transition duration-200">About Us</a>

                <h3 class="font-bold text-lg mb-3">Connect With Us</h3>
                <div class="flex gap-4">
                    <a href="#" class="text-2xl hover:text-yellow-400 transition duration-200"><i
                            class="ri-facebook-fill"></i></a>
                    <a href="#" class="text-2xl hover:text-yellow-400 transition duration-200"><i
                            class="ri-twitter-fill"></i></a>
                    <a href="#" class="text-2xl hover:text-yellow-400 transition duration-200"><i
                            class="ri-instagram-fill"></i></a>
                </div>
            </div>
        </div>
        <div class="border-t border-gray-600 mt-6 pt-4 text-center text-sm">
            <p>© 2025 My Laravel Project. All rights reserved.</p>
            <p>Created by You</p>
        </div>
    </footer>
</body>

</html>
