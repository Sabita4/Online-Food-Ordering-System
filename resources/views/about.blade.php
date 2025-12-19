@extends('layouts.main')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">About <span class="text-yellow-500">MITHO</span></h2>
        <p class="text-gray-600 max-w-3xl mx-auto mb-8">
            MITHO is an online food ordering system that allows customers to browse menus, place orders,
            and track deliveries in real time. Our mission is to connect people with good food through
            an easy-to-use and reliable platform.
        </p>
        <div class="grid md:grid-cols-3 gap-8 text-left">
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-semibold text-yellow-500 mb-2">Our Mission</h3>
                <p class="text-gray-600">To make food delivery simple, smart, and satisfying.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-semibold text-yellow-500 mb-2">Our Vision</h3>
                <p class="text-gray-600">To connect every hungry customer with their favorite local restaurants.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-semibold text-yellow-500 mb-2">Our Values</h3>
                <p class="text-gray-600">Speed, Quality, and Customer Satisfaction.</p>
            </div>
        </div>
    </div>
</div>
@endsection
