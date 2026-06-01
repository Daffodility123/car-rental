@extends('layouts.app')

@section('title', 'Manage Bookings')

@section('content')
<!-- Hero Section -->
<section class="hero-bg py-8">
    <div class="container mx-auto px-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold">Manage <span class="text-gradient">Bookings</span></h1>
        <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-orange-400 transition">
            <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
        </a>
    </div>
</section>

<!-- Bookings Management -->
<section class="py-8 bg-gray-900">
    <div class="container mx-auto px-6">
        <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700">
            @if(session('success'))
                <div class="bg-green-500/20 border border-green-500 text-green-400 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif
            
            @if($bookings->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-gray-400 border-b border-gray-700">
                            <th class="pb-4">ID</th>
                            <th class="pb-4">Customer</th>
                            <th class="pb-4">Car</th>
                            <th class="pb-4">Dates</th>
                            <th class="pb-4">Amount</th>
                            <th class="pb-4">Status</th>
                            <th class="pb-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $booking)
                        <tr class="border-b border-gray-700">
                            <td class="py-4">#{{ $booking->id }}</td>
                            <td class="py-4">
                                <div>
                                    <p class="font-semibold">{{ $booking->full_name }}</p>
                                    <p class="text-gray-400 text-sm">{{ $booking->email }}</p>
                                    <p class="text-gray-400 text-sm">{{ $booking->contact_number }}</p>
                                </div>
                            </td>
                            <td class="py-4">
                                <div>
                                    <p class="font-semibold">{{ $booking->car->car_name }}</p>
                                    <p class="text-gray-400 text-sm">{{ $booking->car->brand }}</p>
                                </div>
                            </td>
                            <td class="py-4">
                                <div>
                                    <p class="text-sm">Pickup: {{ $booking->pickup_date->format('M d, Y') }}</p>
                                    <p class="text-sm">Return: {{ $booking->return_date->format('M d, Y') }}</p>
                                </div>
                            </td>
                            <td class="py-4 font-semibold">₱{{ number_format($booking->total_amount, 2) }}</td>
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
                            <td class="py-4">
                                <div class="flex space-x-2">
                                    @if($booking->status === 'pending')
                                        <form action="{{ route('admin.bookings.approve', $booking->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-green-400 hover:text-green-300 transition" title="Approve">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.bookings.reject', $booking->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-red-400 hover:text-red-300 transition" title="Reject" onclick="return confirm('Reject this booking?')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @elseif($booking->status === 'approved')
                                        <form action="{{ route('admin.bookings.complete', $booking->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-blue-400 hover:text-blue-300 transition" title="Mark as Completed">
                                                <i class="fas fa-check-circle"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-gray-400 text-center py-8">No bookings yet</p>
            @endif
        </div>
    </div>
</section>
@endsection
