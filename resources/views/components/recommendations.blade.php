{{-- @php
    // Get recommendations based on user authentication status
    $recommendations = [];
    $recommendationType = 'Popular';

    if (auth()->check()) {
        // For authenticated users, we'll fetch recommendations via AJAX
    $recommendationType = 'Personalized';
} else {
    // For guests, show popular foods
    $recommendations = \App\Models\Food::popular(8)->with('category')->get();
    }
@endphp

<div class="recommendations-section" x-data="recommendationsComponent()">
    <div class="px-20 py-10">
        <div class="flex justify-between items-center mb-6">
            <h2 class="font-bold text-3xl border-l-4 border-blue-800 pl-2">
                {{ $recommendationType }} Recommendations
                <span x-show="loading" class="text-sm text-gray-500 ml-2">Loading...</span>
            </h2>

            @auth
                <div class="flex gap-2">
                    <button @click="loadRecommendations('personalized')"
                        :class="{ 'bg-blue-600 text-white': activeTab === 'personalized', 'bg-gray-200 text-gray-700': activeTab !== 'personalized' }"
                        class="px-4 py-2 rounded-lg transition-colors duration-200">
                        For You
                    </button>
                    <button @click="loadRecommendations('trending')"
                        :class="{ 'bg-blue-600 text-white': activeTab === 'trending', 'bg-gray-200 text-gray-700': activeTab !== 'trending' }"
                        class="px-4 py-2 rounded-lg transition-colors duration-200">
                        Trending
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

        <!-- Recommendations Grid -->
        <div x-show="!loading && !error"
            class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            <!-- For guests, show static recommendations -->
            @guest
                @foreach ($recommendations as $food)
                    <a href="{{ route('viewfood', $food->id) }}"
                        class="bg-white shadow-md rounded-lg p-4 hover:shadow-lg hover:-translate-y-2 transition-all duration-300">
                        <img src="{{ asset('images/foods/' . $food->photopath) }}" alt="{{ $food->name }}"
                            class="w-full h-48 object-cover rounded-md mb-3">
                        <h3 class="font-bold text-lg">{{ $food->name }}</h3>
                        <p class="text-sm text-gray-600 mb-2">{{ $food->category->name ?? 'Uncategorized' }}</p>
                        <p class="text-blue-500 font-bold">
                            @if ($food->discounted_price && $food->discounted_price > 0)
                                <span class="line-through text-gray-500">Rs. {{ $food->price }}</span>
                                Rs. {{ $food->discounted_price }}
                            @else
                                Rs. {{ $food->price }}
                            @endif
                        </p>
                        <div class="flex items-center mt-2 text-sm text-gray-500">
                            <i class="ri-shopping-cart-line mr-1"></i>
                            <span>{{ $food->order_count ?? 0 }} orders</span>
                        </div>
                    </a>
                @endforeach
            @endguest

            <!-- For authenticated users, dynamic content -->
            @auth
                <template x-for="food in recommendations" :key="food.id">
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
        <div x-show="!loading && !error && recommendations.length === 0" class="text-center py-8 text-gray-500">
            <i class="ri-restaurant-line text-4xl mb-2"></i>
            <p>No recommendations available at the moment.</p>
        </div>
    </div>
</div>

<script>
    function recommendationsComponent() {
        return {
            recommendations: [],
            loading: false,
            error: false,
            errorMessage: '',
            activeTab: 'personalized',

            init() {
                if (document.querySelector('[data-user-authenticated="true"]')) {
                    this.loadRecommendations('personalized');
                }
            },

            async loadRecommendations(type) {
                this.loading = true;
                this.error = false;
                this.activeTab = type;

                try {
                    let url = '';
                    switch (type) {
                        case 'personalized':
                            url = '/api/recommendations';
                            break;
                        case 'trending':
                            url = '/api/recommendations/trending';
                            break;
                        default:
                            url = '/api/recommendations';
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
                        throw new Error('Failed to load recommendations');
                    }

                    const data = await response.json();

                    if (data.success) {
                        this.recommendations = data.data;
                    } else {
                        throw new Error(data.message || 'Failed to load recommendations');
                    }
                } catch (error) {
                    this.error = true;
                    this.errorMessage = error.message;
                    console.error('Error loading recommendations:', error);
                } finally {
                    this.loading = false;
                }
            }
        }
    }
</script> --}}
