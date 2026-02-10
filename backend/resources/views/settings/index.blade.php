@extends('layouts.app')

@section('title', 'Settings - FlyingDarkDev Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold gradient-text mb-2">Settings</h1>
        <p class="text-gray-300">Manage your account and application settings</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Settings -->
        <div class="lg:col-span-2">
            <div class="glass-card p-8">
                <h3 class="text-xl font-bold gradient-text mb-6">Profile Settings</h3>
                <form action="{{ route('settings.update') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Full Name</label>
                            <input id="name" name="name" type="text" required
                                   class="input-glass {{ $errors->has('name') ? 'border-red-500' : '' }}"
                                   value="{{ old('name', auth()->user()->name) }}"
                                   placeholder="Enter your full name">
                            @if ($errors->has('name'))
                                <p class="mt-1 text-sm text-red-400">{{ $errors->first('name') }}</p>
                            @endif
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email Address</label>
                            <input id="email" name="email" type="email" required
                                   class="input-glass {{ $errors->has('email') ? 'border-red-500' : '' }}"
                                   value="{{ old('email', auth()->user()->email) }}"
                                   placeholder="Enter your email">
                            @if ($errors->has('email'))
                                <p class="mt-1 text-sm text-red-400">{{ $errors->first('email') }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary">
                            Update Profile
                        </button>
                    </div>
                </form>
            </div>

            <!-- Password Settings -->
            <div class="glass-card p-8 mt-6">
                <h3 class="text-xl font-bold gradient-text mb-6">Change Password</h3>
                <form action="{{ route('settings.password.update') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-300 mb-2">Current Password</label>
                        <input id="current_password" name="current_password" type="password" required
                               class="input-glass {{ $errors->has('current_password') ? 'border-red-500' : '' }}"
                               placeholder="Enter your current password">
                        @if ($errors->has('current_password'))
                            <p class="mt-1 text-sm text-red-400">{{ $errors->first('current_password') }}</p>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-300 mb-2">New Password</label>
                            <input id="password" name="password" type="password" required
                                   class="input-glass {{ $errors->has('password') ? 'border-red-500' : '' }}"
                                   placeholder="Enter new password">
                            @if ($errors->has('password'))
                                <p class="mt-1 text-sm text-red-400">{{ $errors->first('password') }}</p>
                            @endif
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">Confirm New Password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required
                                   class="input-glass {{ $errors->has('password_confirmation') ? 'border-red-500' : '' }}"
                                   placeholder="Confirm new password">
                            @if ($errors->has('password_confirmation'))
                                <p class="mt-1 text-sm text-red-400">{{ $errors->first('password_confirmation') }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Profile Card -->
            <div class="glass-card p-8 text-center">
                <div class="w-24 h-24 bg-gradient-to-r from-accent-purple to-accent-blue rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-white font-bold text-3xl">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">{{ auth()->user()->name }}</h3>
                <p class="text-gray-300 mb-4">{{ auth()->user()->email }}</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ auth()->user()->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                    {{ ucfirst(auth()->user()->role) }}
                </span>
            </div>

            <!-- Quick Stats -->
            <div class="glass-card p-8">
                <h3 class="text-xl font-bold gradient-text mb-6">Account Stats</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-300">Member Since</span>
                        <span class="text-white font-medium">{{ auth()->user()->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-300">Account Status</span>
                        <span class="text-white font-medium">{{ auth()->user()->is_active ? 'Active' : 'Inactive' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-300">Email Verified</span>
                        <span class="text-white font-medium">{{ auth()->user()->email_verified_at ? 'Yes' : 'No' }}</span>
                    </div>
                </div>
            </div>

            <!-- Application Settings -->
            <div class="glass-card p-8">
                <h3 class="text-xl font-bold gradient-text mb-6">Application Settings</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-300">App Name</span>
                        <span class="text-white font-medium">FlyingDarkDev Admin</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-300">Version</span>
                        <span class="text-white font-medium">1.0.0</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-300">Environment</span>
                        <span class="text-white font-medium">{{ config('app.env') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-300">Database</span>
                        <span class="text-white font-medium">SQLite</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
