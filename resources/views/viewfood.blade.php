@extends('layouts.main')
@section('content')
    <div class="grid grid-cols-5 gap-4 px-20 py-10">
        <div class="col-span-2">
            <img src="{{ asset('images/foods/' . $food->photopath) }}" alt=""
                class="w-full h-96 object-cover rounded-md mb-3">
        </div>
        <div class="col-span-2 border-x-2 px-4">
            <h2 class="font-bold text-3xl">{{ $food->name }}</h2>
            <p class="text-blue-500 font-bold mt-2">
                @if ($food->discounted_price == '' || $food->discounted_price == 0)
                    Rs. {{ $food->price }}
                @else
                    <span class="line-through text-gray-500">Rs. {{ $food->price }}</span>
                    Rs. {{ $food->discounted_price }}
                @endif
            </p>

            {{-- {{stocks}} --}}
            <p>In Stock:{{ $food->stock }}</p>
            <div class="mt-4 flex">
                <form action="{{ route('cart.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="food_id" value="{{ $food->id }}">



                    <span class ="bg-gray-300 px-4 py-1 cursor pointer" id="decrement">-</span>
                    <input type ="text" name="quantity"id="quantity" value="1"
                        min="1"class="border w-12 text-center p-0 py-1" readonly>

                    <span class ="bg-gray-300 px-4 py-1 cursor pointer" id="increment">+</span>

            </div>
            <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded mt-4">Add to Cart</button>
            </form>
        </div>

        {{-- <div class="space-y-4 text-sm sm:text-base text-gray-700">

            <!-- Quick Perks -->
            <div class="flex gap-3 flex-wrap">
                <span class="flex items-center gap-1 bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs font-medium">
                    <i class="ri-truck-fill text-base"></i> Free Delivery
                </span>
                <span
                    class="flex items-center gap-1 bg-yellow-50 text-yellow-600 px-3 py-1 rounded-full text-xs font-medium">
                    <i class="ri-customer-service-2-fill text-base"></i> 24/7 Support
                </span>
            </div>

            <!-- Delivery Card -->
            <div class="bg-white p-4 rounded-xl shadow border">
                <h3 class="text-base font-semibold text-gray-800 mb-2 flex items-center gap-1">🚚 Delivery Options</h3>

                <p class="mb-2">
                    📍 <span class="font-medium">Bagmati, Kathmandu - Newroad</span>
                    <a href="#" class="ml-2 text-blue-600 hover:underline text-sm">Change</a>
                </p>

                <ul class="space-y-1 text-sm">
                    <li>🚚 <strong>Standard Delivery</strong></li>
                    <li>🗓️ By <strong>19–23 Jun</strong></li>
                    <li>💰 Fee: <strong class="text-red-600">Rs. 75</strong></li>
                    <li>💵 COD: <strong class="text-green-600">Available</strong></li>
                </ul>
            </div>
        </div>
 --}}


    </div>

    <div class = "px-20 py-10">
        <h2 class="text-2xl font-bold">Food Description</h2>
        <p class= "py-4">{{ $food->description }}</p>
    </div>
    {{-- Ratings & Reviews --}}
    <div class="px-4 md:px-20 py-12">
        <h3 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6 border-l-4 border-[#d4af37] pl-3">Ratings & Reviews of
            {{ $food->name }}</h3>

        @if ($reviews->count() > 0)
            @foreach ($reviews as $review)
                <div class="mb-6 p-5 border border-gray-200 rounded-xl shadow-gold bg-white">
                    <p class="font-semibold text-lg text-gray-900 mb-1">
                        {{ $review->user->name }}
                        <span class="text-yellow-500">⭐ {{ $review->rating }}</span>
                    </p>
                    <p class="text-gray-700">{{ $review->comment }}</p>
                    @if ($review->imagephoto)
                        <img src="{{ asset('images/reviews/' . $review->imagephoto) }}" alt="Review Image"
                            class="w-24 h-24 object-cover rounded-lg mt-3">
                    @endif
                    <p class="text-gray-600 text-sm mt-2">Reviewed on: {{ $review->created_at->format('d M Y') }}</p>
                </div>
            @endforeach
        @else
            <p class="text-gray-600 italic">No reviews yet.</p>
        @endif

        @php
            $hasOrdered =
                auth()->check() &&
                \App\Models\Order::where('user_id', auth()->id())
                    ->where('food_id', $food->id)
                    ->where('status', 'Delivered')
                    ->exists();
        @endphp
        @if ($hasOrdered)
            {{-- Submit Review Form --}}
            <div class="mt-10 border border-gray-200 rounded-xl p-6 shadow-gold bg-gray-50">
                <h4 class="text-xl font-semibold text-gray-900 mb-4">Submit Your Review</h4>
                <form method="post" action="{{ route('food.review') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="food_id" value="{{ $food->id }}">

                    {{-- Rating and Comment --}}
                    <div class="mb-4">
                        <label for="rating" class="block mb-1 font-medium text-gray-900">Rating:</label>
                        <select name="rating" id="rating"
                            class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-[#d4af37]">
                            <option value="1">⭐ 1 Star</option>
                            <option value="2">⭐ 2 Stars</option>
                            <option value="3">⭐ 3 Stars</option>
                            <option value="4">⭐ 4 Stars</option>
                            <option value="5">⭐ 5 Stars</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="comment" class="block mb-1 font-medium text-gray-900">Comment:</label>
                        <textarea name="comment"
                            class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-[#d4af37]"></textarea>
                    </div>
                    <div>
                        <label for="imagephoto" class="block mb-1 font-medium text-gray-900">Upload Image
                            (optional):</label>
                        <input type="file" name="imagephoto" accept="image/*"
                            class="w-full border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-[#d4af37]">
                    </div>

                    <button type="submit"
                        class="bg-[#d4af37] hover:bg-[#b89730] text-gray-900 font-semibold mt-4 py-2 px-6 rounded-lg shadow-md hover:shadow-lg transition focus:ring-2 focus:ring-[#d4af37]">
                        Submit Review
                    </button>
                </form>
            </div>
        @endif
    </div>

    {{-- Similar Foods Section --}}
    @include('components.similar-foods')
    <script>
        let quantity = document.getElementById('quantity');
        let stock = {{ $food->stock }};
        document.getElementById('increment').addEventListener('click', function() {
            if (parseInt(quantity.value) < stock) {
                quantity.value = parseInt(quantity.value) + 1;
            }
        });
        document.getElementById('decrement').addEventListener('click', function() {
            if (parseInt(quantity.value) > 1) {
                quantity.value = parseInt(quantity.value) - 1;
            }
        });
    </script>

@endsection
