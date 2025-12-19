@extends('layouts.main')
@section('content')
    <div class="max-w-7xl mx-auto p-6">
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-6">Contact Us</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Contact Information -->
            <div class="text-center md:text-left">
                <h2 class="text-xl font-semibold text-gray-700 mb-4">Get in Touch</h2>
                <p class="text-gray-600 mb-2">We'd love to hear from you! Reach out with any questions or feedback.</p>
                <p class="text-gray-600 mb-2"><strong>Phone:</strong> 9843577780</p>
                <p class="text-gray-600 mb-2"><strong>Email:</strong> support@mitho.com</p>
                <p class="text-gray-600"><strong>Address:</strong> Chitwan, Nepal</p>
            </div>
            <!-- Contact Form -->
            <div>
                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" name="name" id="name"
                            class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email"
                            class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                        <textarea name="message" id="message" rows="5"
                            class="w-full p-2 border rounded-md focus:ring-2 focus:ring-blue-500" required></textarea>
                    </div>
                    <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">Send
                        Message</button>
                </form>
            </div>
        </div>
    </div>
@endsection
