@extends('layouts.app')

@section('title', 'Reset Password - FlyingDarkDev Admin')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center">
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 bg-gradient-to-r from-accent-purple to-accent-blue rounded-xl flex items-center justify-center">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                    </svg>
                </div>
            </div>
            <h2 class="text-3xl font-bold gradient-text mb-2">Set New Password</h2>
            <p class="text-gray-300">Choose a strong password for your account</p>
        </div>

        <div class="glass-card p-8">
            <form class="space-y-6" action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $request->token }}">
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email Address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required
                           class="input-glass {{ $errors->has('email') ? 'border-red-500' : '' }}"
                           value="{{ $request->email ?? old('email') }}"
                           placeholder="Enter your email">
                    @if ($errors->has('email'))
                        <p class="mt-1 text-sm text-red-400">{{ $errors->first('email') }}</p>
                    @endif
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-2">New Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required
                           class="input-glass {{ $errors->has('password') ? 'border-red-500' : '' }}"
                           placeholder="Create a new password">
                    @if ($errors->has('password'))
                        <p class="mt-1 text-sm text-red-400">{{ $errors->first('password') }}</p>
                    @endif
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-2">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                           class="input-glass {{ $errors->has('password_confirmation') ? 'border-red-500' : '' }}"
                           placeholder="Confirm your new password">
                    @if ($errors->has('password_confirmation'))
                        <p class="mt-1 text-sm text-red-400">{{ $errors->first('password_confirmation') }}</p>
                    @endif
                </div>

                <div>
                    <button type="submit" class="btn-primary w-full">
                        Reset Password
                    </button>
                </div>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="text-accent-purple hover:text-accent-blue transition-colors">
                        Back to login
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
