{{-- @php
    // Get similar foods based on category
    $similarFoods = $food->getSimilarFoods(8);
@endphp

<div class="similar-foods-section" x-data="similarFoodsComponent()">
    <div class="px-20 py-10">
        <div class="flex justify-between items-center mb-6">
            <h2 class="font-bold text-3xl border-l-4 border-blue-800 pl-2">
                Similar Foods
                <span x-show="loading" class="text-sm text-gray-500 ml-2">Loading...</span>
            </h2>

            @auth
                <div class="flex gap-2">
                    <button @click="loadSimilarFoods('category')"
                        :class="{ 'bg-blue-600 text-white': activeTab === 'category', 'bg-gray-200 text-gray-700': activeTab !== 'category' }"
                        class="px-4 py-2 rounded-lg transition-colors duration-200">
                        Same Category
                    </button>
                    <button @click="loadSimilarFoods('recommended')"
                        :class="{ 'bg-blue-600 text-white': activeTab === 'recommended', 'bg-gray-200 text-gray-700': activeTab !== 'recommended' }"
                        class="px-4 py-2 rounded-lg transition-colors duration-200">
                        Recommended
                    </button>
                </div>
            @endauth
        </div>

        <!-- Loading State -->
        <div x-show="loading" class="flex justify-center items-center py-8">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
        </div>

        <!-- Error State -->
        <div x-show="error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <span x-text="errorMessage"></span>
        </div>

        <!-- Similar Foods Grid -->
        <div x-show="!loading && !error"
            class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            <!-- For guests or initial load, show category-based similar foods -->
            @guest
                @foreach ($similarFoods as $similarFood)
                    <a href="{{ route('viewfood', $similarFood->id) }}"
                        class="bg-white shadow-md rounded-lg p-4 hover:shadow-lg hover:-translate-y-2 transition-all duration-300">
                        <img src="{{ asset('images/foods/' . $similarFood->photopath) }}" alt="{{ $similarFood->name }}"
                            class="w-full h-48 object-cover rounded-md mb-3">
                        <h3 class="font-bold text-lg">{{ $similarFood->name }}</h3>
                        <p class="text-sm text-gray-600 mb-2">{{ $similarFood->category->name ?? 'Uncategorized' }}</p>
                        <p class="text-blue-500 font-bold">
                            @if ($similarFood->discounted_price && $similarFood->discounted_price > 0)
                                <span class="line-through text-gray-500">Rs. {{ $similarFood->price }}</span>
                                Rs. {{ $similarFood->discounted_price }}
                            @else
                                Rs. {{ $similarFood->price }}
                            @endif
                        </p>
                        <div class="flex items-center mt-2 text-sm text-gray-500">
                            <i class="ri-shopping-cart-line mr-1"></i>
                            <span>{{ $similarFood->order_count ?? 0 }} orders</span>
                        </div>
                    </a>
                @endforeach
            @endguest

            <!-- For authenticated users, dynamic content -->
            @auth
                <template x-for="food in similarFoods" :key="food.id">
                    <a :href="`/viewfood/${food.id}`"
                        class="bg-white shadow-md rounded-lg p-4 hover:shadow-lg hover:-translate-y-2 transition-all duration-300">
                        <img :src="`/images/foods/${food.photopath}`" :alt="food.name"
                            class="w-full h-48 object-cover rounded-md mb-3">
                        <h3 class="font-bold text-lg" x-text="food.name"></h3>
                        <p class="text-sm text-gray-600 mb-2" x-text="food.category ? food.category.name : 'Uncategorized'">
                        </p>
                        <p class="text-blue-500 font-bold">
                            <span x-show="food.discounted_price && food.discounted_price > 0"
                                class="line-through text-gray-500" x-text="`Rs. ${food.price}`"></span>
                            <span
                                x-text="`Rs. ${food.discounted_price && food.discounted_price > 0 ? food.discounted_price : food.price}`"></span>
                        </p>
                        <div class="flex items-center mt-2 text-sm text-gray-500">
                            <i class="ri-shopping-cart-line mr-1"></i>
                            <span x-text="`${food.order_count || 0} orders`"></span>
                        </div>
                    </a>
                </template>
            @endauth
        </div>

        <!-- Empty State -->
        <div x-show="!loading && !error && similarFoods.length === 0" class="text-center py-8 text-gray-500">
            <i class="ri-restaurant-line text-4xl mb-2"></i>
            <p>No similar foods available at the moment.</p>
        </div>
    </div>
</div>

<script>
    function similarFoodsComponent() {
        return {
            similarFoods: [],
            loading: false,
            error: false,
            errorMessage: '',
            activeTab: 'category',
            currentFoodId: {{ $food->id }},

            init() {
                if (document.querySelector('[data-user-authenticated="true"]')) {
                    // Initialize with category-based similar foods
                    this.similarFoods = @json($similarFoods);
                }
            },

            async loadSimilarFoods(type) {
                this.loading = true;
                this.error = false;
                this.activeTab = type;

                try {
                    let url = '';
                    switch (type) {
                        case 'category':
                            // Use the existing similar foods from the same category
                            this.similarFoods = @json($similarFoods);
                            this.loading = false;
                            return;
                        case 'recommended':
                            url = `/api/recommendations/similar/${this.currentFoodId}`;
                            break;
                        default:
                            url = `/api/recommendations/similar/${this.currentFoodId}`;
                    }

                    const response = await fetch(url, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                                'content') || ''
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Failed to load similar foods');
                    }

                    const data = await response.json();

                    if (data.success) {
                        this.similarFoods = data.data;
                    } else {
                        throw new Error(data.message || 'Failed to load similar foods');
                    }
                } catch (error) {
                    this.error = true;
                    this.errorMessage = error.message;
                    console.error('Error loading similar foods:', error);
                } finally {
                    this.loading = false;
                }
            }
        }
    }
</script> --}}
