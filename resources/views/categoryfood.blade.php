@extends('layouts.main')
@section('content')
    <div class="px-20 py-10">
        <h2 class="font-bold text-3xl border-l-4 border-blue-500 pl-2">{{ $category->name }} foods</h2>
        <!-- Filter Dropdown -->
        <div class="flex justify-end mb-6">
            <form action="{{ route('categoryfood', $category->id) }}" method="GET" class="flex items-center">
                <label for="sort" class="mr-3 text-gray-700 font-medium text-sm md:text-base">Sort By:</label>
                <select name="sort" id="sort" onchange="this.form.submit()"
                    class="border border-gray-200 rounded-full px-4 py-2 text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-[#d4af37] transition-all duration-300 text-sm md:text-base">
                    <option value="" {{ request('sort') == '' ? 'selected' : '' }}>Default</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price (Low to High)
                    </option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price (High to Low)
                    </option>
                    <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>Title (A to Z)</option>
                    <option value="title_desc" {{ request('sort') == 'title_desc' ? 'selected' : '' }}>Title (Z to A)
                    </option>
                    <option value="created_at_desc" {{ request('sort') == 'created_at_desc' ? 'selected' : '' }}>Latest
                        Added</option>
                    <option value="created_at_asc" {{ request('sort') == 'created_at_asc' ? 'selected' : '' }}>Oldest Added
                    </option>
                </select>
            </form>
        </div>
        <!-- Food Items -->
        <div class="grid grid-cols-4 gap-4 mt-5">
            @if ($foods->isEmpty())
                <p>No foods found in this category.</p>
            @else
                @foreach ($foods as $food)
                    <a href="{{ route('viewfood', $food->id) }}"
                        class="bg-white shadow-md rounded-lg p-4 hover:shadow-lg hover:-translate-y-2 transition-all duration-300">
                        <img src="{{ asset('images/foods/' . $food->photopath) }}" alt="{{ $food->name }}"
                            class="w-full h-48 object-cover rounded-md mb-3">
                        <h3 class="font-bold text-xl">{{ $food->name }}</h3>
                        <p class="text-blue-500 font-bold mt-2">
                            @if (is_null($food->discounted_price) || $food->discounted_price == 0)
                                Rs. {{ $food->price }}
                            @else
                                <span class="line-through text-gray-500">Rs. {{ $food->price }}</span>
                                Rs. {{ $food->discounted_price }}
                            @endif
                        </p>
                    </a>
                @endforeach
            @endif
        </div>
        <!-- Pagination -->
        <div>
            {{ $foods->appends(request()->query())->links() }}
        </div>
    </div>
@endsection
