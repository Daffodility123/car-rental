@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<!-- Hero Section -->
<section class="hero-bg py-8">
    <div class="container mx-auto px-6">
        <h1 class="text-3xl font-bold">Admin <span class="text-gradient">Dashboard</span></h1>
    </div>
</section>

<!-- Dashboard Content -->
<section class="py-8 bg-gray-900">
    <div class="container mx-auto px-6">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm">Total Cars</p>
                        <h3 class="text-3xl font-bold text-gradient">{{ $totalCars }}</h3>
                    </div>
                    <div class="w-12 h-12 gradient-orange rounded-full flex items-center justify-center">
                        <i class="fas fa-car text-white"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm">Available Cars</p>
                        <h3 class="text-3xl font-bold text-green-400">{{ $availableCars }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-white"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm">Total Bookings</p>
                        <h3 class="text-3xl font-bold text-gradient">{{ $totalBookings }}</h3>
                    </div>
                    <div class="w-12 h-12 gradient-orange rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar text-white"></i>
                    </div>
                </div>
            </div>
            
            <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-400 text-sm">Pending Bookings</p>
                        <h3 class="text-3xl font-bold text-yellow-400">{{ $pendingBookings }}</h3>
                    </div>
                    <div class="w-12 h-12 bg-yellow-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-white"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <a href="{{ route('admin.cars') }}" class="bg-gray-800 rounded-2xl p-6 border border-gray-700 hover:border-orange-400 transition card-hover">
                <div class="text-center">
                    <div class="w-16 h-16 mx-auto mb-4 gradient-orange rounded-full flex items-center justify-center">
                        <i class="fas fa-car text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold">Manage Cars</h3>
                </div>
            </a>
            
            <a href="{{ route('admin.bookings') }}" class="bg-gray-800 rounded-2xl p-6 border border-gray-700 hover:border-orange-400 transition card-hover">
                <div class="text-center">
                    <div class="w-16 h-16 mx-auto mb-4 gradient-orange rounded-full flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold">Manage Bookings</h3>
                </div>
            </a>
            
            <a href="{{ route('admin.users') }}" class="bg-gray-800 rounded-2xl p-6 border border-gray-700 hover:border-orange-400 transition card-hover">
                <div class="text-center">
                    <div class="w-16 h-16 mx-auto mb-4 gradient-orange rounded-full flex items-center justify-center">
                        <i class="fas fa-users text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold">Manage Users</h3>
                </div>
            </a>
            
            <a href="{{ route('home') }}" class="bg-gray-800 rounded-2xl p-6 border border-gray-700 hover:border-orange-400 transition card-hover">
                <div class="text-center">
                    <div class="w-16 h-16 mx-auto mb-4 gradient-orange rounded-full flex items-center justify-center">
                        <i class="fas fa-home text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold">View Site</h3>
                </div>
            </a>
        </div>
        
        <!-- Recent Bookings -->
        <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700">
            <h3 class="text-xl font-bold mb-6">Recent Bookings</h3>
            
            @if($recentBookings->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-gray-400 border-b border-gray-700">
                            <th class="pb-4">ID</th>
                            <th class="pb-4">Customer</th>
                            <th class="pb-4">Car</th>
                            <th class="pb-4">Dates</th>
                            <th class="pb-4">Status</th>
                            <th class="pb-4">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentBookings as $booking)
                        <tr class="border-b border-gray-700">
                            <td class="py-4">#{{ $booking->id }}</td>
                            <td class="py-4">{{ $booking->full_name }}</td>
                            <td class="py-4">{{ $booking->car->car_name }}</td>
                            <td class="py-4 text-sm">
                                {{ $booking->pickup_date->format('M d') }} - {{ $booking->return_date->format('M d') }}
                            </td>
                            <td class="py-4">
                                @if($booking->status === 'pending')
                                    <span class="bg-yellow-500/20 text-yellow-400 px-3 py-1 rounded-full text-sm">Pending</span>
                                @elseif($booking->status === 'approved')
                                    <span class="bg-green-500/20 text-green-400 px-3 py-1 rounded-full text-sm">Approved</span>
                                @elseif($booking->status === 'rejected')
                                    <span class="bg-red-500/20 text-red-400 px-3 py-1 rounded-full text-sm">Rejected</span>
                                @elseif($booking->status === 'completed')
                                    <span class="bg-blue-500/20 text-blue-400 px-3 py-1 rounded-full text-sm">Completed</span>
                                @endif
                            </td>
                            <td class="py-4 font-semibold">₱{{ number_format($booking->total_amount, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-gray-400 text-center py-8">No recent bookings</p>
            @endif
        </div>
    </div>
</section>
@endsection
