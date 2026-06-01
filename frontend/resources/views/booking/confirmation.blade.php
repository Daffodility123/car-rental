@extends('layouts.app')

@section('title', 'Booking Confirmation')

@section('content')
<!-- Hero Section -->
<section class="hero-bg py-16">
    <div class="container mx-auto px-6 text-center">
        <div class="w-20 h-20 mx-auto mb-6 gradient-orange rounded-full flex items-center justify-center">
            <i class="fas fa-check text-white text-3xl"></i>
        </div>
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Booking <span class="text-gradient">Confirmed!</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto">Your booking has been submitted successfully. We will contact you shortly to confirm your reservation.</p>
    </div>
</section>

<!-- Booking Details Section -->
<section class="py-16 bg-gray-900">
    <div class="container mx-auto px-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-gray-800 rounded-2xl p-8 border border-gray-700">
                <h3 class="text-2xl font-bold mb-6">Booking Details</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Car Information -->
                    <div>
                        <h4 class="text-lg font-semibold mb-4 text-orange-400">Vehicle Information</h4>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-400">Car Model:</span>
                                <span class="font-semibold">{{ $booking->car->car_name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Brand:</span>
                                <span class="font-semibold">{{ $booking->car->brand }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Transmission:</span>
                                <span class="font-semibold">{{ $booking->car->transmission }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Daily Rate:</span>
                                <span class="font-semibold">₱{{ number_format($booking->car->price, 2) }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Booking Information -->
                    <div>
                        <h4 class="text-lg font-semibold mb-4 text-orange-400">Reservation Details</h4>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-400">Booking ID:</span>
                                <span class="font-semibold">#{{ $booking->id }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Status:</span>
                                <span class="font-semibold {{ $booking->status === 'pending' ? 'text-yellow-400' : 'text-green-400' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Pickup Date:</span>
                                <span class="font-semibold">{{ $booking->pickup_date->format('F d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Return Date:</span>
                                <span class="font-semibold">{{ $booking->return_date->format('F d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-400">Total Amount:</span>
                                <span class="font-semibold text-gradient text-xl">₱{{ number_format($booking->total_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Customer Information -->
                <div class="mt-8 pt-8 border-t border-gray-700">
                    <h4 class="text-lg font-semibold mb-4 text-orange-400">Customer Information</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <span class="text-gray-400 block text-sm">Name</span>
                            <span class="font-semibold">{{ $booking->full_name }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block text-sm">Email</span>
                            <span class="font-semibold">{{ $booking->email }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block text-sm">Contact Number</span>
                            <span class="font-semibold">{{ $booking->contact_number }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Actions -->
                <div class="mt-8 flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('home') }}" class="btn-primary flex-1 text-center py-3 rounded-xl text-white font-semibold">
                        <i class="fas fa-home mr-2"></i>Back to Home
                    </a>
                    @if(auth()->check())
                        <a href="{{ route('booking.my') }}" class="border-2 border-orange-400 text-orange-400 flex-1 text-center py-3 rounded-xl font-semibold hover:bg-orange-400 hover:text-white transition">
                            <i class="fas fa-list mr-2"></i>View My Bookings
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
