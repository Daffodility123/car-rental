@extends('layouts.app')

@section('title', 'Manage Users')

@section('content')
<!-- Hero Section -->
<section class="hero-bg py-8">
    <div class="container mx-auto px-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold">Manage <span class="text-gradient">Users</span></h1>
        <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-orange-400 transition">
            <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
        </a>
    </div>
</section>

<!-- Users Management -->
<section class="py-8 bg-gray-900">
    <div class="container mx-auto px-6">
        <div class="bg-gray-800 rounded-2xl p-6 border border-gray-700">
            <h3 class="text-xl font-bold mb-6">All Users</h3>
            
            @if($users->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-gray-400 border-b border-gray-700">
                            <th class="pb-4">ID</th>
                            <th class="pb-4">Name</th>
                            <th class="pb-4">Email</th>
                            <th class="pb-4">Role</th>
                            <th class="pb-4">Bookings</th>
                            <th class="pb-4">Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="border-b border-gray-700">
                            <td class="py-4">#{{ $user->id }}</td>
                            <td class="py-4 font-semibold">{{ $user->name }}</td>
                            <td class="py-4">{{ $user->email }}</td>
                            <td class="py-4">
                                @if($user->role === 'admin')
                                    <span class="bg-orange-500/20 text-orange-400 px-3 py-1 rounded-full text-sm">Admin</span>
                                @else
                                    <span class="bg-gray-500/20 text-gray-400 px-3 py-1 rounded-full text-sm">User</span>
                                @endif
                            </td>
                            <td class="py-4">{{ $user->bookings->count() }}</td>
                            <td class="py-4 text-sm">{{ $user->created_at->format('M d, Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-gray-400 text-center py-8">No users registered yet</p>
            @endif
        </div>
    </div>
</section>
@endsection
