@extends('layouts.app')

@section('content')
<section class="min-h-screen flex items-center justify-center bg-gradient-to-br from-red-50 via-orange-50 to-yellow-50">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="mb-8">
            <div class="inline-flex items-center justify-center w-32 h-32 bg-gradient-to-r from-red-500 to-orange-500 rounded-full mb-8">
                <span class="text-6xl font-bold text-white">500</span>
            </div>
        </div>
        
        <h1 class="text-4xl md:text-6xl font-bold mb-6">
            <span class="bg-gradient-to-r from-red-600 to-orange-600 bg-clip-text text-transparent">Server Error</span><br>
            <span class="text-gray-900">Something Went Wrong</span>
        </h1>
        
        <p class="text-xl text-gray-600 mb-8 max-w-xl mx-auto leading-relaxed">
            Our servers are experiencing some technical difficulties. Don't worry, our team is working hard to get everything back up and running smoothly.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-12">
            <a href="{{ route('home') }}" class="bg-gradient-to-r from-red-600 to-orange-600 text-white px-8 py-4 rounded-xl text-lg font-semibold hover:from-red-700 hover:to-orange-700 transition-all duration-300 shadow-2xl hover:shadow-red-500/25">
                Back to Home
            </a>
            <button onclick="location.reload()" class="bg-white text-gray-700 px-8 py-4 rounded-xl text-lg font-semibold border-2 border-gray-200 hover:border-orange-300 hover:bg-orange-50 transition-all duration-300 shadow-lg">
                Try Again
            </button>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100 max-w-lg mx-auto">
            <h3 class="text-xl font-bold text-gray-900 mb-4">What happened?</h3>
            <div class="text-left space-y-3 text-gray-600">
                <p class="flex items-center">
                    <svg class="w-5 h-5 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    Server temporarily unavailable
                </p>
                <p class="flex items-center">
                    <svg class="w-5 h-5 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Our team is investigating
                </p>
                <p class="flex items-center">
                    <svg class="w-5 h-5 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Expected resolution: 15-30 minutes
                </p>
            </div>
        </div>

        <div class="mt-8 text-sm text-gray-500">
            <p>Error ID: {{ uniqid() }} | Time: {{ date('Y-m-d H:i:s') }}</p>
        </div>
    </div>
    
    <!-- Floating Elements -->
    <div class="absolute top-20 left-10 w-20 h-20 bg-gradient-to-r from-red-400 to-orange-400 rounded-full opacity-20 animate-bounce"></div>
    <div class="absolute bottom-20 right-10 w-16 h-16 bg-gradient-to-r from-orange-400 to-yellow-400 rounded-full opacity-20 animate-pulse"></div>
    <div class="absolute top-1/2 right-20 w-12 h-12 bg-gradient-to-r from-yellow-400 to-red-400 rounded-full opacity-20 animate-bounce delay-1000"></div>
</section>
@endsection