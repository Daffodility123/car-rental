@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
<!-- Hero Section -->
<section class="hero-bg py-16">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">My <span class="text-gradient">Bookings</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto">View and manage your car rental reservations</p>
    </div>
</section>

<!-- Bookings List Section -->
<section class="py-16 bg-gray-900">
    <div class="container mx-auto px-6">
        <div class="max-w-6xl mx-auto">
            @forelse($bookings as $booking)
            <div class="bg-gray-800 rounded-2xl p-6 mb-6 border border-gray-700">
                <div class="flex flex-col md:flex-row gap-6">
                    <div class="md:w-1/4">
                        <img src="{{ $booking->car->image ? asset('storage/' . $booking->car->image) : asset('images/car-placeholder.jpg') }}" 
                             alt="{{ $booking->car->car_name }}" 
                             class="w-full h-32 object-cover rounded-xl">
                    </div>
                    <div class="md:w-3/4">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
                            <div>
                                <h3 class="text-xl font-bold">{{ $booking->car->car_name }}</h3>
                                <p class="text-gray-400">{{ $booking->car->brand }}</p>
                            </div>
                            <div class="mt-2 md:mt-0">
                                @if($booking->status === 'pending')
                                    <span class="bg-yellow-500/20 text-yellow-400 px-4 py-2 rounded-full text-sm font-semibold">
                                        <i class="fas fa-clock mr-1"></i>Pending
                                    </span>
                                @elseif($booking->status === 'approved')
                                    <span class="bg-green-500/20 text-green-400 px-4 py-2 rounded-full text-sm font-semibold">
                                        <i class="fas fa-check mr-1"></i>Approved
                                    </span>
                                @elseif($booking->status === 'rejected')
                                    <span class="bg-red-500/20 text-red-400 px-4 py-2 rounded-full text-sm font-semibold">
                                        <i class="fas fa-times mr-1"></i>Rejected
                                    </span>
                                @elseif($booking->status === 'completed')
                                    <span class="bg-blue-500/20 text-blue-400 px-4 py-2 rounded-full text-sm font-semibold">
                                        <i class="fas fa-check-circle mr-1"></i>Completed
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                            <div>
                                <span class="text-gray-400 block">Booking ID</span>
                                <span class="font-semibold">#{{ $booking->id }}</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block">Pickup Date</span>
                                <span class="font-semibold">{{ $booking->pickup_date->format('M d, Y') }}</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block">Return Date</span>
                                <span class="font-semibold">{{ $booking->return_date->format('M d, Y') }}</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block">Total Amount</span>
                                <span class="font-semibold text-gradient">₱{{ number_format($booking->total_amount, 2) }}</span>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-700 flex gap-4">
                            <a href="{{ route('booking.confirmation', $booking->id) }}" class="text-orange-400 hover:text-orange-300 transition text-sm">
                                <i class="fas fa-eye mr-1"></i>View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center text-gray-400 py-12">
                <i class="fas fa-calendar-alt text-4xl mb-4"></i>
                <p class="text-xl mb-4">No bookings yet</p>
                <a href="{{ route('cars.index') }}" class="btn-primary px-8 py-3 rounded-full text-white font-semibold inline-block">
                    Browse Cars
                </a>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
