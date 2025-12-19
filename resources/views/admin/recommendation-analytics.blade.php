{{-- @extends('layouts.app')
@section('title', 'Recommendation Analytics')

@section('content')
    <div class="p-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Recommendation Analytics</h1>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="ri-user-fill text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Users</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $recommendationStats['total_users'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600">
                        <i class="ri-shopping-cart-fill text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Orders</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $recommendationStats['total_orders'] }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                        <i class="ri-restaurant-fill text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Unique Foods Ordered</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $recommendationStats['unique_foods_ordered'] }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <i class="ri-bar-chart-fill text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Avg Orders/User</p>
                        <p class="text-2xl font-semibold text-gray-900">{{ $recommendationStats['avg_orders_per_user'] }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Popular and Trending Foods -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Popular Foods -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">Most Popular Foods</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach ($popularFoods as $index => $food)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <span class="text-lg font-bold text-gray-400 mr-3">#{{ $index + 1 }}</span>
                                    <img src="{{ asset('images/foods/' . $food->photopath) }}" alt="{{ $food->name }}"
                                        class="w-12 h-12 object-cover rounded-lg mr-4">
                                    <div>
                                        <h3 class="font-semibold text-gray-900">{{ $food->name }}</h3>
                                        <p class="text-sm text-gray-600">{{ $food->category->name ?? 'Uncategorized' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">{{ $food->orders_count ?? 0 }} orders</p>
                                    <p class="text-sm text-gray-600">Rs. {{ $food->price }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Trending Foods -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900">Trending Foods (Last 30 Days)</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach ($trendingFoods as $index => $food)
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <span class="text-lg font-bold text-gray-400 mr-3">#{{ $index + 1 }}</span>
                                    <img src="{{ asset('images/foods/' . $food->photopath) }}" alt="{{ $food->name }}"
                                        class="w-12 h-12 object-cover rounded-lg mr-4">
                                    <div>
                                        <h3 class="font-semibold text-gray-900">{{ $food->name }}</h3>
                                        <p class="text-sm text-gray-600">{{ $food->category->name ?? 'Uncategorized' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">{{ $food->orders_count ?? 0 }} orders</p>
                                    <p class="text-sm text-gray-600">Rs. {{ $food->price }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Category Preferences -->
        <div class="bg-white rounded-lg shadow mb-8">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">Category Preferences</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach ($categoryPreferences as $index => $category)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <span class="text-lg font-bold text-gray-400 mr-3">#{{ $index + 1 }}</span>
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $category->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $category->order_count }} total orders</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="w-32 bg-gray-200 rounded-full h-2">
                                    @php
                                        $maxOrders = $categoryPreferences->max('order_count');
                                        $percentage = $maxOrders > 0 ? ($category->order_count / $maxOrders) * 100 : 0;
                                    @endphp
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">{{ number_format($percentage, 1) }}%</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Top Users -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">Top Users by Order Count</h2>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach ($userOrderPatterns as $index => $userPattern)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <span class="text-lg font-bold text-gray-400 mr-3">#{{ $index + 1 }}</span>
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                    <i class="ri-user-fill text-blue-600"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $userPattern->user->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $userPattern->order_count }} orders</p>
                                </div>
                            </div>
                            <button onclick="getUserRecommendations({{ $userPattern->user_id }})"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                View Recommendations
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Recommendation Modal -->
    <div id="recommendationModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[80vh] overflow-y-auto">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <h3 class="text-xl font-semibold text-gray-900">User Recommendations</h3>
                        <button onclick="closeRecommendationModal()" class="text-gray-400 hover:text-gray-600">
                            <i class="ri-close-line text-2xl"></i>
                        </button>
                    </div>
                </div>
                <div id="recommendationContent" class="p-6">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <script>
        function getUserRecommendations(userId) {
            fetch(`/admin/recommendations/user/${userId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayRecommendations(data);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        function displayRecommendations(data) {
            const modal = document.getElementById('recommendationModal');
            const content = document.getElementById('recommendationContent');

            let html = `
        <div class="mb-6">
            <h4 class="font-semibold text-lg mb-2">User: ${data.user.name}</h4>
            <p class="text-gray-600">${data.user.email}</p>
        </div>

        <div class="mb-6">
            <h5 class="font-semibold mb-3">Recommended Foods:</h5>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    `;

            data.recommendations.forEach(food => {
                html += `
            <div class="border rounded-lg p-4">
                <div class="flex items-center">
                    <img src="/images/foods/${food.photopath}" alt="${food.name}" class="w-16 h-16 object-cover rounded-lg mr-3">
                    <div>
                        <h6 class="font-semibold">${food.name}</h6>
                        <p class="text-sm text-gray-600">${food.category ? food.category.name : 'Uncategorized'}</p>
                        <p class="text-sm font-semibold text-blue-600">Rs. ${food.price}</p>
                    </div>
                </div>
            </div>
        `;
            });

            html += `
            </div>
        </div>

        <div>
            <h5 class="font-semibold mb-3">Order History:</h5>
            <div class="space-y-2">
    `;

            data.order_history.forEach(order => {
                html += `
            <div class="flex justify-between items-center p-2 bg-gray-50 rounded">
                <span>${order.food.name}</span>
                <span class="text-sm text-gray-600">${order.created_at}</span>
            </div>
        `;
            });

            html += `
            </div>
        </div>
    `;

            content.innerHTML = html;
            modal.classList.remove('hidden');
        }

        function closeRecommendationModal() {
            document.getElementById('recommendationModal').classList.add('hidden');
        }
    </script>
@endsection --}}
