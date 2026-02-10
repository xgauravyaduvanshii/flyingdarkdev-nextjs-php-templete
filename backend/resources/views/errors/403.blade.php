@extends('layouts.app')

@section('title', 'Access Denied - FlyingDarkDev Admin')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full text-center">
        <div class="mb-8">
            <div class="w-24 h-24 bg-gradient-to-r from-red-500 to-pink-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m0 0v-2m0 2h-2m2 0h2m-2-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h1 class="text-6xl font-bold gradient-text mb-4">403</h1>
            <h2 class="text-2xl font-bold text-white mb-4">Access Denied</h2>
            <p class="text-gray-300 mb-8">
                You don't have permission to access this resource. Please contact your administrator if you believe this is an error.
            </p>
        </div>

        <div class="space-y-4">
            <a href="{{ route('dashboard') }}" class="btn-primary inline-block">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Go to Dashboard
            </a>
            <div class="text-gray-400">
                <a href="{{ route('login') }}" class="text-accent-purple hover:text-accent-blue transition-colors">
                    Login with different account
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
