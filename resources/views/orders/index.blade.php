@extends('layouts.app')
@section('title', 'Orders')

@section('content')

    <!-- Desktop View -->
    <div class="hidden lg:block bg-white shadow-lg rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gradient-to-r from-gray-700 to-gray-800 text-white">
                    <tr>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider">Date</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider">Product</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider">Customer</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider">Contact</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider">Price</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider">Qty</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider">Total</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider">Payment</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold uppercase tracking-wider">Status</th>
                        <th class="px-4 py-4 text-center text-xs font-semibold uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($orders as $order)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $order->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ asset('images/foods/' . $order->food->photopath) }}"
                                         alt="{{ $order->food->name }}"
                                         class="w-16 h-16 object-cover rounded-lg shadow-md">
                                    <span class="text-sm font-medium text-gray-900">{{ $order->food->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $order->name }}</div>
                                <div class="text-xs text-gray-500 truncate max-w-[200px]" title="{{ $order->address }}">
                                    {{ $order->address }}
                                </div>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">{{ $order->phone }}</td>
                            <td class="px-4 py-4 text-sm text-gray-900">Rs. {{ number_format($order->price, 2) }}</td>
                            <td class="px-4 py-4 text-sm text-gray-900">
                                <span class="inline-flex items-center justify-center w-8 h-8 bg-gray-100 rounded-full font-semibold">
                                    {{ $order->quantity }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-sm font-bold text-green-600">
                                Rs. {{ number_format($order->price * $order->quantity, 2) }}
                            </td>
                            <td class="px-4 py-4">
                                <div class="text-sm text-gray-900">{{ $order->payment_method }}</div>
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    @if($order->payment_status == 'Paid') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ $order->payment_status }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full
                                    @if($order->status == 'Pending') bg-blue-100 text-blue-800
                                    @elseif($order->status == 'Processing') bg-yellow-100 text-yellow-800
                                    @elseif($order->status == 'Delivered') bg-green-100 text-green-800
                                    @elseif($order->status == 'Cancelled') bg-red-100 text-red-800
                                    @endif">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex gap-2 justify-center flex-wrap">
                                    <a href="{{ route('orders.status', [$order->id, 'Pending']) }}"
                                       class="px-3 py-1.5 bg-blue-500 text-white text-xs font-medium rounded-md hover:bg-blue-600 transition shadow-sm"
                                       title="Pending">Pending</a>
                                    <a href="{{ route('orders.status', [$order->id, 'Processing']) }}"
                                       class="px-3 py-1.5 bg-yellow-500 text-white text-xs font-medium rounded-md hover:bg-yellow-600 transition shadow-sm"
                                       title="Processing">Process</a>
                                    <a href="{{ route('orders.status', [$order->id, 'Delivered']) }}"
                                       class="px-3 py-1.5 bg-green-500 text-white text-xs font-medium rounded-md hover:bg-green-600 transition shadow-sm"
                                       title="Delivered">Deliver</a>
                                    <a href="{{ route('orders.status', [$order->id, 'Cancelled']) }}"
                                       class="px-3 py-1.5 bg-red-500 text-white text-xs font-medium rounded-md hover:bg-red-600 transition shadow-sm"
                                       title="Cancelled">Cancel</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile/Tablet View -->
    <div class="lg:hidden space-y-4">
        @foreach ($orders as $order)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <!-- Order Header -->
                <div class="bg-gradient-to-r from-gray-700 to-gray-800 px-4 py-3 flex justify-between items-center">
                    <span class="text-white text-sm font-semibold">
                        {{ $order->created_at->format('M d, Y') }}
                    </span>
                    <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full
                        @if($order->status == 'Pending') bg-blue-100 text-blue-800
                        @elseif($order->status == 'Processing') bg-yellow-100 text-yellow-800
                        @elseif($order->status == 'Delivered') bg-green-100 text-green-800
                        @elseif($order->status == 'Cancelled') bg-red-100 text-red-800
                        @endif">
                        {{ $order->status }}
                    </span>
                </div>

                <!-- Order Body -->
                <div class="p-4 space-y-4">
                    <!-- Product Info -->
                    <div class="flex space-x-4">
                        <img src="{{ asset('images/foods/' . $order->food->photopath) }}"
                             alt="{{ $order->food->name }}"
                             class="w-20 h-20 object-cover rounded-lg shadow-md">
                        <div class="flex-1">
                            <h3 class="text-base font-bold text-gray-900">{{ $order->food->name }}</h3>
                            <div class="mt-1 space-y-1">
                                <p class="text-sm text-gray-600">
                                    <span class="font-medium">Price:</span> Rs. {{ number_format($order->price, 2) }}
                                </p>
                                <p class="text-sm text-gray-600">
                                    <span class="font-medium">Qty:</span> {{ $order->quantity }}
                                </p>
                                <p class="text-sm font-bold text-green-600">
                                    <span class="font-medium text-gray-600">Total:</span> Rs. {{ number_format($order->price * $order->quantity, 2) }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Info -->
                    <div class="border-t pt-3 space-y-2">
                        <div class="flex items-start">
                            <span class="text-sm font-medium text-gray-600 w-24">Customer:</span>
                            <span class="text-sm text-gray-900 flex-1">{{ $order->name }}</span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-sm font-medium text-gray-600 w-24">Phone:</span>
                            <span class="text-sm text-gray-900 flex-1">{{ $order->phone }}</span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-sm font-medium text-gray-600 w-24">Address:</span>
                            <span class="text-sm text-gray-900 flex-1">{{ $order->address }}</span>
                        </div>
                    </div>

                    <!-- Payment Info -->
                    <div class="border-t pt-3 flex justify-between items-center">
                        <div>
                            <span class="text-sm text-gray-600">Payment Method:</span>
                            <p class="text-sm font-medium text-gray-900">{{ $order->payment_method }}</p>
                        </div>
                        <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full
                            @if($order->payment_status == 'Paid') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ $order->payment_status }}
                        </span>
                    </div>

                    <!-- Action Buttons -->
                    <div class="border-t pt-3">
                        <p class="text-xs text-gray-500 mb-2">Update Status:</p>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('orders.status', [$order->id, 'Pending']) }}"
                               class="px-4 py-2 bg-blue-500 text-white text-sm font-medium rounded-lg hover:bg-blue-600 transition text-center shadow-sm">
                                Pending
                            </a>
                            <a href="{{ route('orders.status', [$order->id, 'Processing']) }}"
                               class="px-4 py-2 bg-yellow-500 text-white text-sm font-medium rounded-lg hover:bg-yellow-600 transition text-center shadow-sm">
                                Processing
                            </a>
                            <a href="{{ route('orders.status', [$order->id, 'Delivered']) }}"
                               class="px-4 py-2 bg-green-500 text-white text-sm font-medium rounded-lg hover:bg-green-600 transition text-center shadow-sm">
                                Delivered
                            </a>
                            <a href="{{ route('orders.status', [$order->id, 'Cancelled']) }}"
                               class="px-4 py-2 bg-red-500 text-white text-sm font-medium rounded-lg hover:bg-red-600 transition text-center shadow-sm">
                                Cancelled
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-left">
        {{ $orders->links() }}
    </div>
</div>
@endsection
