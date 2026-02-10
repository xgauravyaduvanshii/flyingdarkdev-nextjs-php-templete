@extends('layouts.app')

@section('title', 'Server Error - FlyingDarkDev Admin')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full text-center">
        <div class="mb-8">
            <div class="w-24 h-24 bg-gradient-to-r from-red-500 to-pink-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
            </div>
            <h1 class="text-6xl font-bold gradient-text mb-4">500</h1>
            <h2 class="text-2xl font-bold text-white mb-4">Server Error</h2>
            <p class="text-gray-300 mb-8">
                Something went wrong on our end. Our team has been notified and is working to fix this issue.
            </p>
        </div>

        <div class="space-y-4">
            <a href="{{ route('dashboard') }}" class="btn-primary inline-block">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Refresh Page
            </a>
            <div class="text-gray-400 space-y-2">
                <a href="{{ url('/') }}" class="text-accent-purple hover:text-accent-blue transition-colors block">
                    Back to Home
                </a>
                <p class="text-sm">
                    If the problem persists, please contact support.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
