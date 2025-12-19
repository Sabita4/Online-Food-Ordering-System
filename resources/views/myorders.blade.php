@extends('layouts.main')
@section('content')

<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6">Order Management</h1>

    <!-- Desktop Table View -->
    <div class="hidden md:block overflow-x-auto rounded-lg shadow-lg">
        <table class="min-w-full bg-white border border-gray-200">
            <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Order Date</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Food</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Name</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Contact</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider">Address</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider">Price</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider">Qty</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider">Total</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider">Payment</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider">Pay Status</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($orders as $order)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, h:i A') }}
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex items-center space-x-3">
                                <img src="{{ asset('images/foods/' . $order->food->photopath) }}"
                                     alt="{{ $order->food->name }}"
                                     class="h-12 w-12 object-cover rounded-full shadow-sm">
                                <span class="text-sm font-medium text-gray-900">{{ $order->food->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-4 text-sm text-gray-700">{{ $order->name }}</td>
                        <td class="px-4 py-4 text-sm text-gray-700">{{ $order->phone }}</td>
                        <td class="px-4 py-4 text-sm text-gray-600 max-w-xs truncate">{{ $order->address }}</td>
                        <td class="px-4 py-4 text-center text-sm font-medium text-gray-800">
                            ৳{{ number_format($order->price, 2) }}
                        </td>
                        <td class="px-4 py-4 text-center text-sm text-gray-700">{{ $order->quantity }}</td>
                        <td class="px-4 py-4 text-center text-sm font-bold text-indigo-600">
                            ৳{{ number_format($order->price * $order->quantity, 2) }}
                        </td>
                        <td class="px-4 py-4 text-center">
                            <span class="inline-block px-2 py-1 text-xs font-medium rounded-full
                                @if($order->payment_method == 'Cash') bg-yellow-100 text-yellow-800
                                @elseif($order->payment_method == 'Card') bg-blue-100 text-blue-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ $order->payment_method }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <span class="inline-block px-2 py-1 text-xs font-medium rounded-full
                                @if($order->payment_status == 'Paid') bg-green-100 text-green-800
                                @elseif($order->payment_status == 'Pending') bg-orange-100 text-orange-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ $order->payment_status }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-center">
                            <span class="inline-block px-2 py-1 text-xs font-medium rounded-full
                                @if($order->status == 'Pending') bg-yellow-100 text-yellow-800
                                @elseif($order->status == 'Processing') bg-blue-100 text-blue-800
                                @elseif($order->status == 'Delivered') bg-green-100 text-green-800
                                @elseif($order->status == 'Cancelled') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-center text-sm">
                            @if($order->status == 'Pending')
                                <form action="{{ route('order.cancel') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="orderid" value="{{ $order->id }}">
                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white font-medium px-3 py-1.5 rounded-md text-xs transition transform hover:scale-105 shadow-sm">
                                        Cancel
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400 text-xs">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" class="px-4 py-8 text-center text-gray-500">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Card View -->
    <div class="block md:hidden space-y-4">
        @forelse ($orders as $order)
            <div class="bg-white p-5 rounded-xl shadow-md border border-gray-100 hover:shadow-lg transition">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('images/foods/' . $order->food->photopath) }}"
                             alt="{{ $order->food->name }}"
                             class="h-16 w-16 object-cover rounded-full shadow-sm">
                        <div>
                            <h3 class="font-semibold text-gray-800">{{ $order->food->name }}</h3>
                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, h:i A') }}</p>
                        </div>
                    </div>
                    <span class="inline-block px-2 py-1 text-xs font-medium rounded-full
                        @if($order->status == 'Pending') bg-yellow-100 text-yellow-800
                        @elseif($order->status == 'Delivered') bg-green-100 text-green-800
                        @elseif($order->status == 'Cancelled') bg-red-100 text-red-800
                        @else bg-blue-100 text-blue-800 @endif">
                        {{ $order->status }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-3 text-sm mb-3">
                    <div>
                        <p class="text-gray-600">Customer</p>
                        <p class="font-medium">{{ $order->name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Phone</p>
                        <p class="font-medium">{{ $order->phone }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-gray-600">Address</p>
                        <p class="font-medium text-xs">{{ $order->address }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Price</p>
                        <p class="font-medium">৳{{ number_format($order->price, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Qty</p>
                        <p class="font-medium">{{ $order->quantity }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Total</p>
                        <p class="font-bold text-indigo-600">৳{{ number_format($order->price * $order->quantity, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Payment</p>
                        <p class="font-medium text-xs">{{ $order->payment_method }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Pay Status</p>
                        <span class="inline-block px-2 py-0.5 text-xs font-medium rounded-full
                            @if($order->payment_status == 'Paid') bg-green-100 text-green-800
                            @else bg-orange-100 text-orange-800 @endif">
                            {{ $order->payment_status }}
                        </span>
                    </div>
                </div>

                <div class="flex justify-end">
                    @if($order->status == 'Pending')
                        <form action="{{ route('order.cancel') }}" method="POST">
                            @csrf
                            <input type="hidden" name="orderid" value="{{ $order->id }}">
                            <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition transform hover:scale-105">
                                Cancel Order
                            </button>
                        </form>
                    @else
                        <span class="text-gray-400 text-sm">No action available</span>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-8 text-gray-500 bg-white rounded-xl shadow">
                No orders found.
            </div>
        @endforelse
    </div>
</div>

@endsection
