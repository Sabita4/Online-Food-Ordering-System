@extends('layouts.app')
@section('title', 'Foods')

@section('content')
    <!-- Header row with "Add Product" button -->
    <div class="flex justify-end items-center mb-6">
        <a href="{{ route('foods.create') }}"
            class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-5 py-2.5 rounded-lg transition duration-200 shadow-lg hover:shadow-xl flex items-center gap-2 font-medium">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Product
        </a>
    </div>

    <!-- Responsive Table Container -->
    <div class="overflow-x-auto bg-white rounded-xl shadow-lg border border-gray-100">
        <table class="min-w-full text-sm text-left table-auto">
            <thead class="bg-gradient-to-r from-gray-50 to-gray-100 text-gray-700 uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-4 py-4 font-semibold">Picture</th>
                    <th class="px-4 py-4 font-semibold">Food</th>
                    <th class="px-4 py-4 font-semibold">Price</th>
                    <th class="px-4 py-4 font-semibold">Discount</th>
                    <th class="px-4 py-4 font-semibold">Description</th>
                    <th class="px-4 py-4 font-semibold">Stock</th>
                    <th class="px-4 py-4 font-semibold">Category</th>
                    <th class="px-4 py-4 font-semibold text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-800 divide-y divide-gray-100">
                @forelse ($foods as $food)
                    <tr class="hover:bg-blue-50 transition duration-150">
                        <td class="p-3">
                            <img src="{{ asset('images/foods/' . $food->photopath) }}" alt="{{ $food->name }}"
                                class="w-16 h-16 object-cover rounded-lg mx-auto shadow-md ring-2 ring-gray-100">
                        </td>
                        <td class="p-3 font-medium text-gray-900">{{ $food->name }}</td>
                        <td class="p-3">
                            <span class="font-semibold text-gray-900">Rs {{ number_format($food->price) }}</span>
                        </td>
                        <td class="p-3">
                            @if ($food->discounted_price)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                    Rs {{ number_format($food->discounted_price) }}
                                </span>
                            @else
                                <span class="text-gray-400">--</span>
                            @endif
                        </td>
                        <td class="p-3 max-w-xs">
                            <span class="text-gray-600 line-clamp-2">{{ $food->description }}</span>
                        </td>
                        <td class="p-3">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                {{ $food->stock > 10 ? 'bg-green-100 text-green-800' : ($food->stock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ $food->stock }}
                            </span>
                        </td>
                        <td class="p-3">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $food->category->name }}
                            </span>
                        </td>
                        <td class="p-3">
                            <div class="flex flex-wrap justify-center gap-2">
                                <a href="{{ route('foods.edit', $food->id) }}"
                                    class="inline-flex items-center gap-1 bg-blue-500 hover:bg-blue-600 text-white text-xs px-4 py-2 rounded-lg transition shadow-md hover:shadow-lg font-medium">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    Edit
                                </a>
                                <form action="{{ route('foods.destroy', $food->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this item?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center gap-1 bg-red-500 hover:bg-red-600 text-white text-xs px-4 py-2 rounded-lg transition shadow-md hover:shadow-lg font-medium">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-12 text-center">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <p class="text-gray-500 font-medium">No food items found</p>
                            <p class="text-gray-400 text-sm mt-1">Start by adding your first product</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $foods->links('pagination::tailwind') }}
    </div>
@endsection
