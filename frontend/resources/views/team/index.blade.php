@extends('layouts.app')

@section('title', 'Our Team')

@section('content')
<!-- Hero Section -->
<section class="hero-bg py-16">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Our <span class="text-gradient">Team</span></h1>
        <p class="text-gray-400 max-w-2xl mx-auto">Meet the dedicated professionals behind JE CEBU TOUR</p>
    </div>
</section>

<!-- Team Section -->
<section class="py-16 bg-gray-900">
    <div class="container mx-auto px-6">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($teamMembers as $member)
                <div class="bg-gray-800 rounded-2xl overflow-hidden border border-gray-700 card-hover transition-all duration-300">
                    <div class="relative">
                        <div class="w-full h-64 bg-gradient-to-br from-orange-500 to-yellow-500 flex items-center justify-center">
                            <i class="fas fa-user text-white text-6xl opacity-50"></i>
                        </div>
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold mb-2">{{ $member['name'] }}</h3>
                        <p class="text-orange-400 mb-4">{{ $member['position'] }}</p>
                        <div class="flex items-center justify-center text-gray-400 text-sm">
                            <i class="fas fa-envelope mr-2"></i>
                            <span>{{ $member['contact'] }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
