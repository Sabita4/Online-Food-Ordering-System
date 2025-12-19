@extends('layouts.main')
@section('content')
    <!-- Hero Section -->
    <section class="relative w-full h-[70vh] flex items-center justify-center overflow-hidden" aria-label="Welcome Banner">
        <img src="{{ asset('images/image.png') }}"
             alt="Delicious Food"
             class="absolute inset-0 w-full h-full object-cover brightness-50"
             onerror="this.src='{{ asset('images/placeholder.jpg') }}';">
        <div class="absolute inset-0 bg-gradient-to-b from-black/30 to-black/50"></div>
        <div class="relative z-10 text-center text-white px-4 max-w-4xl">
            <h1 class="text-4xl md:text-6xl font-bold mb-4 drop-shadow-lg animate-fade-in">Welcome to</h1>
            <h2 class="text-2xl md:text-4xl font-semibold drop-shadow-md">The World of Tasty & Fresh Food</h2>
            <p class="mt-6 text-lg md:text-xl opacity-90 hidden sm:block">Explore our delicious menu and order your favorites</p>
        </div>
    </section>

    <!-- Container -->
    <div class="container mx-auto px-4 md:px-6 py-12 bg-gray-50">

        <!-- Top Selling Foods -->
        <section aria-labelledby="top-selling-title">
            <div class="flex items-center justify-between mb-6">
                <h2 id="top-selling-title" class="font-bold text-2xl md:text-3xl border-l-4 border-blue-700 pl-3">
                    Top Selling Foods
                </h2>
                <span class="text-sm text-gray-600 hidden sm:inline">Most popular items</span>
            </div>

            @if($topFoods && count($topFoods) > 0)
                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-6">
                    @foreach ($topFoods as $food)
                        @php
                            $foodItem = \App\Models\Food::find($food->food_id);
                        @endphp
                        @if($foodItem)
                            <article class="group">
                                <a href="{{ route('viewfood', $foodItem->id) }}"
                                   class="block bg-white shadow-md rounded-2xl overflow-hidden transform hover:scale-[1.03] hover:shadow-xl transition-all duration-300"
                                   aria-label="View details for {{ $foodItem->name }}">
                                    <div class="relative overflow-hidden">
                                        <img src="{{ asset('images/foods/' . $foodItem->photopath) }}"
                                             alt="{{ $foodItem->name }}"
                                             class="w-full h-48 md:h-52 object-cover group-hover:scale-110 transition-transform duration-300"
                                             loading="lazy"
                                             onerror="this.src='{{ asset('images/placeholder-food.jpg') }}';">
                                    </div>
                                    <div class="p-4">
                                        <h3 class="font-bold text-base md:text-lg truncate group-hover:text-blue-700 transition-colors">
                                            {{ $foodItem->name }}
                                        </h3>
                                        <div class="mt-2">
                                            @if ($foodItem->discounted_price > 0 && $foodItem->discounted_price < $foodItem->price)
                                                <div class="flex items-center gap-2 flex-wrap">
                                                    <span class="text-gray-500 line-through text-sm">Rs. {{ number_format($foodItem->price, 2) }}</span>
                                                    <span class="text-red-600 font-bold text-lg">Rs. {{ number_format($foodItem->discounted_price, 2) }}</span>
                                                </div>
                                            @else
                                                <span class="text-blue-600 font-bold text-lg">Rs. {{ number_format($foodItem->price, 2) }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            </article>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-lg shadow p-8 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <p class="text-gray-600 text-lg">No top selling foods available at the moment.</p>
                </div>
            @endif
        </section>

        <!-- Latest Foods -->
        <section class="mt-16" aria-labelledby="latest-foods-title">
            <div class="flex items-center justify-between mb-6">
                <h2 id="latest-foods-title" class="font-bold text-2xl md:text-3xl border-l-4 border-blue-700 pl-3">
                    Latest Foods
                </h2>
                <span class="text-sm text-gray-600 hidden sm:inline">Recently added</span>
            </div>

            @if($latestfoods && count($latestfoods) > 0)
                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-6">
                    @foreach ($latestfoods as $food)
                        <article class="group">
                            <a href="{{ route('viewfood', $food->id) }}"
                               class="block bg-white shadow-md rounded-2xl overflow-hidden transform hover:scale-[1.03] hover:shadow-xl transition-all duration-300"
                               aria-label="View details for {{ $food->name }}">
                                <div class="relative overflow-hidden">
                                    <img src="{{ asset('images/foods/' . $food->photopath) }}"
                                         alt="{{ $food->name }}"
                                         class="w-full h-48 md:h-52 object-cover group-hover:scale-110 transition-transform duration-300"
                                         loading="lazy"
                                         onerror="this.src='{{ asset('images/placeholder-food.jpg') }}';">
                                </div>
                                <div class="p-4">
                                    <h3 class="font-bold text-base md:text-lg truncate group-hover:text-blue-700 transition-colors">
                                        {{ $food->name }}
                                    </h3>
                                    <div class="mt-2">
                                        @if ($food->discounted_price > 0 && $food->discounted_price < $food->price)
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="text-gray-500 line-through text-sm">Rs. {{ number_format($food->price, 2) }}</span>
                                                <span class="text-red-600 font-bold text-lg">Rs. {{ number_format($food->discounted_price, 2) }}</span>
                                            </div>
                                        @else
                                            <span class="text-blue-600 font-bold text-lg">Rs. {{ number_format($food->price, 2) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-lg shadow p-8 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <p class="text-gray-600 text-lg">No new foods available at the moment.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
