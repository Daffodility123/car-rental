@extends('layouts.app')

@section('title', 'Our Cars')

@section('content')
<!-- Hero Section -->
<section class="hero-bg py-16">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Our <span class="text-gradient">Fleet</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto">Choose from our wide selection of well-maintained vehicles perfect for any occasion</p>
    </div>
</section>

<!-- Search & Filter Section -->
<section class="py-8 bg-gray-800">
    <div class="container mx-auto px-6">
        <form action="{{ route('cars.search') }}" method="GET" class="bg-gray-900 p-6 rounded-2xl border border-gray-700">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-gray-400 mb-2 text-sm">Brand</label>
                    <select name="brand" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none">
                        <option value="">All Brands</option>
                        <option value="Toyota">Toyota</option>
                        <option value="Mitsubishi">Mitsubishi</option>
                        <option value="Honda">Honda</option>
                        <option value="Ford">Ford</option>
                        <option value="Nissan">Nissan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-400 mb-2 text-sm">Transmission</label>
                    <select name="transmission" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none">
                        <option value="">All Types</option>
                        <option value="Matic">Automatic</option>
                        <option value="Manual">Manual</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-400 mb-2 text-sm">Min Price (₱)</label>
                    <input type="number" name="min_price" placeholder="1000" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none">
                </div>
                <div>
                    <label class="block text-gray-400 mb-2 text-sm">Max Price (₱)</label>
                    <input type="number" name="max_price" placeholder="5000" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none">
                </div>
            </div>
            <div class="mt-4 text-center">
                <button type="submit" class="btn-primary px-8 py-3 rounded-full text-white font-semibold">
                    <i class="fas fa-search mr-2"></i>Search Cars
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Cars Grid Section -->
<section class="py-16 bg-gray-900">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse($cars as $car)
            <div class="bg-gray-800 rounded-2xl overflow-hidden card-hover transition-all duration-300 border border-gray-700">
                <div class="relative">
                    <img src="{{ $car->image ? asset('storage/' . $car->image) : asset('images/car-placeholder.jpg') }}" 
                         alt="{{ $car->car_name }}" 
                         class="w-full h-48 object-cover">
                    @if($car->status === 'available')
                        <div class="absolute top-4 left-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            Available
                        </div>
                    @else
                        <div class="absolute top-4 left-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            {{ ucfirst($car->status) }}
                        </div>
                    @endif
                    <div class="absolute top-4 right-4 bg-orange-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        {{ $car->transmission }}
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">{{ $car->car_name }}</h3>
                    <p class="text-gray-400 mb-4">{{ $car->brand }}</p>
                    
                    <div class="grid grid-cols-2 gap-2 mb-4 text-sm text-gray-400">
                        <div class="flex items-center">
                            <i class="fas fa-user mr-2 text-orange-400"></i>
                            <span>{{ $car->seats }} Seats</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-gas-pump mr-2 text-orange-400"></i>
                            <span>{{ $car->fuel_type }}</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-2xl font-bold text-gradient">₱{{ number_format($car->price, 2) }}</span>
                            <span class="text-gray-400 text-sm">/day</span>
                        </div>
                    </div>
                    
                    @if($car->status === 'available')
                        <a href="{{ route('booking.create', ['carId' => $car->id]) }}" 
                           class="btn-primary block text-center py-3 rounded-xl text-white font-semibold">
                            Book Now
                        </a>
                    @else
                        <button disabled class="bg-gray-600 text-gray-400 block text-center py-3 rounded-xl font-semibold cursor-not-allowed">
                            Not Available
                        </button>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-full text-center text-gray-400 py-12">
                <i class="fas fa-car text-4xl mb-4"></i>
                <p>No cars available at the moment.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
