@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Vouchers</h1>

        @if ($vouchers->count() > 0)
            <table class="min-w-full bg-white border border-gray-300">
                <thead>
                    <tr>
                        <th class="py-2 px-4 border-b">Code</th>
                        <th class="py-2 px-4 border-b">Discount</th>
                        <th class="py-2 px-4 border-b">Valid From</th>
                        <th class="py-2 px-4 border-b">Valid Until</th>
                        <th class="py-2 px-4 border-b">Status</th>
                        <th class="py-2 px-4 border-b">Used At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($vouchers as $voucher)
                        <tr>
                            <td class="py-2 px-4 border-b">{{ $voucher->code }}</td>
                            <td class="py-2 px-4 border-b">{{ $voucher->formatted_discount }}</td>
                            <td class="py-2 px-4 border-b">{{ $voucher->valid_from?->format('Y-m-d') ?? 'Always' }}</td>
                            <td class="py-2 px-4 border-b">{{ $voucher->valid_until?->format('Y-m-d') ?? 'Always' }}</td>
                            <td class="py-2 px-4 border-b">
                                <span
                                    class="px-2 py-1 rounded text-sm {{ $voucher->used ? 'bg-red-200 text-red-800' : 'bg-green-200 text-green-800' }}">
                                    {{ $voucher->used ? 'Used' : 'Active' }}
                                </span>
                            </td>
                            <td class="py-2 px-4 border-b">{{ $voucher->used_at?->format('Y-m-d H:i') ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $vouchers->links() }} {{-- Pagination --}}
        @else
            <p>No vouchers available.</p>
        @endif
    </div>
@endsection
