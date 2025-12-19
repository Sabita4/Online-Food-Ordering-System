@extends('layouts.main')
@section('content')
    <div class="shadow-lg p-4 flex justify-between items-center border rounded-lg">
        <div class="flex gap-4">
            <img src="{{ asset('images/foods/' . $cart->food->photopath) }}" alt="" class="h-32 w-32 object-cover">

            <div>
                <h1 class="font-bold text-xl">{{ $cart->food->name }}</h1>
                <p class="text-gray-500">
                    @if ($cart->food->discounted_price)
                        <span class="text-red-600 font-bold text-lg">
                            Rs. {{ $cart->food->discounted_price }}
                        </span>
                        <span class="text-gray-500 line-through">
                            Rs. {{ $cart->food->price }}
                        </span>
                    @else
                        <span class="text-red-600 font-bold text-lg">
                            Rs. {{ $cart->food->price }}
                        </span>
                    @endif
                </p>
                <p class="text-gray-500">Quantity: {{ $cart->quantity }}</p>
            </div>
        </div>
        <form action="{{ route('vouchers.apply') }}" method="POST"
            class="max-w-md mx-auto p-6 bg-white shadow-lg rounded-xl">
            @csrf
            <div class="grid gap-6">
                <input type="hidden" name="totprice" value="{{ $cart->food->discounted_price * $cart->quantity }}">

                <label for="voucher_code" class="text-lg font-medium text-gray-700">Voucher Code</label>
                <input type="text" name="code" id="voucher_code" placeholder="Enter voucher code"
                    value="{{ old('code') }}"
                    class="border-2 border-gray-300 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                @error('code')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit"
                class="mt-6 w-full bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-semibold">
                Apply Voucher
            </button>
        </form>

        @if (session('success'))
            <div class="mt-4 max-w-md mx-auto bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg"
                role="alert">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mt-4 max-w-md mx-auto bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg"
                role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{-- Optional: Show applied voucher summary
        @if (session('applied_voucher'))
            @php $applied = \App\Models\Voucher::find(session('applied_voucher')); @endphp
            @if ($applied)
                <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mt-4">
                    Applied: {{ $applied->formatted_discount }}
                </div>
            @endif
        @endif --}}

        <div class="grid gap-4">
            <form action="/order/store/{{ $cart->id }}/{{ session('code') ? session('code') : 'none' }}"
                method="POST">
                @csrf
                <button type="submit" class="bg-blue-600 text-white px-8 py-2 rounded-lg">Cash On delivery</button>
            </form>
            <form action="https://rc-epay.esewa.com.np/api/epay/main/v2/form" method="POST">
                <input type="hidden" id="amount" name="amount" value="100" required>
                <input type="hidden" id="tax_amount" name="tax_amount" value ="0" required>
                <input type="hidden" id="total_amount" name="total_amount" value="110" required>
                <input type="hidden" id="transaction_uuid" name="transaction_uuid" value="241028" required>
                <input type="hidden" id="product_code" name="product_code" value ="EPAYTEST" required>
                <input type="hidden" id="product_service_charge" name="product_service_charge" value="0" required>
                <input type="hidden" id="product_delivery_charge" name="product_delivery_charge" value="0" required>
                <input type="hidden" id="success_url" name="success_url" value="{{ route('order.esewa', [$cart->id]) }}"
                    required>
                <input type="hidden" id="failure_url" name="failure_url" value="https://developer.esewa.com.np/failure"
                    required>
                <input type="hidden" id="signed_field_names" name="signed_field_names"
                    value="total_amount,transaction_uuid,product_code" required>

                <input type="hidden" id="signature" name="signature" value="i94zsd3oXF6ZsSr/kGqT4sSzYQzjj1W/waxjWyRwaME="
                    required>
                <input value="Pay with eSewa" type="submit" class="bg-green-600 text-white px-8 py-2 rounded-lg">
            </form>
        </div>
    </div>

    @php
        $totalamount =
            $cart->food->discounted_price != ''
                ? $cart->food->discounted_price * $cart->quantity
                : $cart->food->price * $cart->quantity;
        $transaction_uuid = time() . rand(1000, 9999);
        $message = "total_amount=$totalamount,transaction_uuid=$transaction_uuid,product_code=EPAYTEST";
        $secret_key = '8gBm/:&EnhH.1/q';
        $signature = hash_hmac('sha256', $message, $secret_key, true);
        $signature = base64_encode($signature);
    @endphp

    <script>
        document.getElementById('amount').value = '{{ $totalamount }}';
        document.getElementById('total_amount').value = '{{ $totalamount }}';
        document.getElementById('transaction_uuid').value = '{{ $transaction_uuid }}';
        document.getElementById('signature').value = '{{ $signature }}';
    </script>
@endsection
