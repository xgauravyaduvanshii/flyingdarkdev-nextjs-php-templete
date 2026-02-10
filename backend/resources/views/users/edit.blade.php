@extends('layouts.app')

@section('title', 'Edit User - FlyingDarkDev Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-3xl font-bold gradient-text mb-2">Edit User</h1>
        <p class="text-gray-300">Update user information</p>
    </div>

    <!-- Form -->
    <div class="glass-card p-8">
        <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-300 mb-2">Full Name</label>
                    <input id="name" name="name" type="text" required
                           class="input-glass {{ $errors->has('name') ? 'border-red-500' : '' }}"
                           value="{{ old('name', $user->name) }}"
                           placeholder="Enter user's full name">
                    @if ($errors->has('name'))
                        <p class="mt-1 text-sm text-red-400">{{ $errors->first('name') }}</p>
                    @endif
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email Address</label>
                    <input id="email" name="email" type="email" required
                           class="input-glass {{ $errors->has('email') ? 'border-red-500' : '' }}"
                           value="{{ old('email', $user->email) }}"
                           placeholder="Enter user's email">
                    @if ($errors->has('email'))
                        <p class="mt-1 text-sm text-red-400">{{ $errors->first('email') }}</p>
                    @endif
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password (leave blank to keep current)</label>
                    <input id="password" name="password" type="password"
                           class="input-glass {{ $errors->has('password') ? 'border-red-500' : '' }}"
                           placeholder="Enter new password">
                    @if ($errors->has('password'))
                        <p class="mt-1 text-sm text-red-400">{{ $errors->first('password') }}</p>
                    @endif
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                           class="input-glass {{ $errors->has('password_confirmation') ? 'border-red-500' : '' }}"
                           placeholder="Confirm new password">
                    @if ($errors->has('password_confirmation'))
                        <p class="mt-1 text-sm text-red-400">{{ $errors->first('password_confirmation') }}</p>
                    @endif
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-gray-300 mb-2">Role</label>
                    <select id="role" name="role" required
                            class="input-glass {{ $errors->has('role') ? 'border-red-500' : '' }}">
                        <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @if ($errors->has('role'))
                        <p class="mt-1 text-sm text-red-400">{{ $errors->first('role') }}</p>
                    @endif
                </div>

                <div>
                    <label class="flex items-center space-x-3">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                               class="h-4 w-4 text-accent-purple focus:ring-accent-purple border-gray-300 rounded">
                        <span class="text-sm font-medium text-gray-300">Active User</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end space-x-4">
                <a href="{{ route('users.index') }}" class="btn-glass">
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    Update User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
