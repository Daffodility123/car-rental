@extends('layouts.app')

@section('title', 'Login')

@section('content')
<!-- Login Section -->
<section class="hero-bg min-h-screen flex items-center justify-center py-16">
    <div class="container mx-auto px-6">
        <div class="max-w-md mx-auto">
            <div class="bg-gray-800 rounded-2xl p-8 border border-gray-700">
                <div class="text-center mb-8">
                    <div class="logo-circle mx-auto mb-4">
                        <i class="fas fa-car text-white text-2xl"></i>
                    </div>
                    <h1 class="text-3xl font-bold mb-2">Welcome <span class="text-gradient">Back</span></h1>
                    <p class="text-gray-400">Login to your account</p>
                </div>
                
                @if(session('error'))
                    <div class="bg-red-500/20 border border-red-500 text-red-400 px-4 py-3 rounded-lg mb-6">
                        {{ session('error') }}
                    </div>
                @endif
                
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-gray-400 mb-2">Email Address</label>
                            <input type="email" 
                                   name="email" 
                                   value="{{ old('email') }}"
                                   class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none"
                                   required
                                   autofocus>
                        </div>
                        
                        <div>
                            <label class="block text-gray-400 mb-2">Password</label>
                            <input type="password" 
                                   name="password" 
                                   class="w-full bg-gray-900 border border-gray-700 rounded-lg px-4 py-3 text-white focus:border-orange-400 focus:outline-none"
                                   required>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <label class="flex items-center">
                                <input type="checkbox" name="remember" class="mr-2">
                                <span class="text-gray-400 text-sm">Remember me</span>
                            </label>
                            <a href="#" class="text-orange-400 text-sm hover:underline">Forgot password?</a>
                        </div>
                        
                        <button type="submit" class="btn-primary w-full py-4 rounded-xl text-white font-semibold text-lg">
                            Login
                        </button>
                    </div>
                </form>
                
                <div class="mt-6 text-center">
                    <p class="text-gray-400">Don't have an account? 
                        <a href="{{ route('register') }}" class="text-orange-400 hover:underline">Register</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
