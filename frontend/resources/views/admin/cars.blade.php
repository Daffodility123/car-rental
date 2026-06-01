@extends('layouts.app')

@section('title', 'Manage Cars')

@section('content')
<!-- Hero Section -->
<section class="hero-bg py-8">
    <div class="container mx-auto px-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold">Manage <span class="text-gradient">Cars</span></h1>
        <a href="{{ route('home') }}" class="text-gray-400 hover:text-orange-400 transition">
            <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
        </a>
    </div>
</section>

<!-- Cars Management -->
<section class="py-8 bg-gray-900">
    <div class="container mx-auto px-6">
        <!-- Add Car Form -->
        <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700 mb-8">
            <h3 class="text-xl font-bold mb-6">Add New Car</h3>
            
            @if(session('success'))
                <div class="bg-green-500/20 border border-green-500 text-green-400 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif
            
            <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-gray-400 mb-2">Car Name *</label>
                        <input type="text" name="car_name" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none" required>
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Brand *</label>
                        <input type="text" name="brand" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none" required>
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Price per Day (₱) *</label>
                        <input type="number" step="0.01" name="price" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none" required>
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Transmission *</label>
                        <select name="transmission" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none" required>
                            <option value="Matic">Automatic</option>
                            <option value="Manual">Manual</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Seats *</label>
                        <input type="number" name="seats" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none" required>
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Fuel Type *</label>
                        <select name="fuel_type" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none" required>
                            <option value="Gasoline">Gasoline</option>
                            <option value="Diesel">Diesel</option>
                            <option value="Hybrid">Hybrid</option>
                            <option value="Electric">Electric</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-gray-400 mb-2">Image</label>
                        <input type="file" name="image" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none" accept="image/*">
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-gray-400 mb-2">Description</label>
                        <textarea name="description" rows="3" class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none resize-none"></textarea>
                    </div>
                </div>
                
                <div class="mt-6">
                    <button type="submit" class="btn-primary px-8 py-3 rounded-xl text-white font-semibold">
                        <i class="fas fa-plus mr-2"></i>Add Car
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Cars List -->
        <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700">
            <h3 class="text-xl font-bold mb-6">All Cars</h3>
            
            @if($cars->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-gray-400 border-b border-gray-700">
                            <th class="pb-4">Image</th>
                            <th class="pb-4">Car Name</th>
                            <th class="pb-4">Brand</th>
                            <th class="pb-4">Price/Day</th>
                            <th class="pb-4">Transmission</th>
                            <th class="pb-4">Status</th>
                            <th class="pb-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cars as $car)
                        <tr class="border-b border-gray-700">
                            <td class="py-4">
                                @if($car->image)
                                    <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->car_name }}" class="w-16 h-12 object-cover rounded">
                                @else
                                    <div class="w-16 h-12 bg-gray-700 rounded flex items-center justify-center">
                                        <i class="fas fa-car text-gray-500"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 font-semibold">{{ $car->car_name }}</td>
                            <td class="py-4">{{ $car->brand }}</td>
                            <td class="py-4">₱{{ number_format($car->price, 2) }}</td>
                            <td class="py-4">{{ $car->transmission }}</td>
                            <td class="py-4">
                                @if($car->status === 'available')
                                    <span class="bg-green-500/20 text-green-400 px-3 py-1 rounded-full text-sm">Available</span>
                                @elseif($car->status === 'reserved')
                                    <span class="bg-yellow-500/20 text-yellow-400 px-3 py-1 rounded-full text-sm">Reserved</span>
                                @else
                                    <span class="bg-red-500/20 text-red-400 px-3 py-1 rounded-full text-sm">Maintenance</span>
                                @endif
                            </td>
                            <td class="py-4">
                                <form action="{{ route('admin.cars.delete', $car->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 transition" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-gray-400 text-center py-8">No cars added yet</p>
            @endif
        </div>
    </div>
</section>
@endsection
