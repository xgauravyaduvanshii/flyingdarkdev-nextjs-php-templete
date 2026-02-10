@extends('layouts.app')

@section('title', 'Forgot Password - FlyingDarkDev Admin')

@section('content')
<div class="min-h-screen relative overflow-hidden">
    <div class="absolute inset-0 opacity-70">
        <div class="absolute -top-24 -left-20 w-72 h-72 bg-emerald-500/20 blur-3xl rounded-full"></div>
        <div class="absolute bottom-10 -right-24 w-96 h-96 bg-amber-500/20 blur-3xl rounded-full"></div>
    </div>

    <div class="relative z-10 flex items-center justify-center min-h-screen px-6 py-16">
        <div class="w-full max-w-4xl grid grid-cols-1 lg:grid-cols-2 gap-10">
            <div class="flex flex-col justify-center space-y-6">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-r from-emerald-400 to-amber-400 rounded-xl flex items-center justify-center">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                        </svg>
                    </div>
                    <span class="text-lg font-semibold gradient-text">Flyingdarkdev</span>
                </div>

                <h1 class="text-4xl md:text-5xl font-bold leading-tight">
                    Reset access
                    <span class="gradient-text">in one step</span>
                </h1>
                <p class="text-gray-300 text-lg max-w-md">
                    We will send a secure link to your inbox to get you back in.
                </p>
            </div>

            <div class="flex items-center justify-center">
                <div class="w-full max-w-md glass-card p-8">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold">Forgot password</h2>
                        <p class="text-gray-300">Enter your email address</p>
                    </div>

                    @if (session('status'))
                        <div class="mb-4 p-3 rounded-lg border border-emerald-400/40 bg-emerald-500/10 text-emerald-200 text-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form class="space-y-5" action="{{ route('password.email') }}" method="POST">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email Address</label>
                            <input id="email" name="email" type="email" autocomplete="email" required
                                   class="input-glass"
                                   value="{{ old('email') }}"
                                   placeholder="you@example.com">
                            @if ($errors->has('email'))
                                <p class="mt-1 text-sm text-red-400">{{ $errors->first('email') }}</p>
                            @endif
                        </div>

                        <button type="submit" class="btn-primary w-full">
                            Send Reset Link
                        </button>

                        <div class="text-center">
                            <a href="{{ route('login') }}" class="text-emerald-300 hover:text-amber-300 transition-colors">
                                Back to login
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
