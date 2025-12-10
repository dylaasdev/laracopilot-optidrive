@extends('layouts.admin')

@section('page-title', 'Careers Management')
@section('page-description', 'Manage career paths and their requirements')

@section('content')
<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="relative">
                <input type="text" placeholder="Search careers..." 
                       class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <select class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option>All Categories</option>
                <option>Software Development</option>
                <option>Data Science</option>
                <option>Design</option>
                <option>Infrastructure</option>
            </select>
        </div>
        <button class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2 rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-300 shadow-lg">
            Add New Career
        </button>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    @foreach($data['careers'] as $career)
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 card-hover">
        <div class="flex items-start justify-between mb-6">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900">{{ $career['title'] }}</h3>
                    <p class="text-gray-600">{{ $career['category'] }}</p>
                </div>
            </div>
            <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                {{ ucfirst($career['status']) }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-blue-50 p-4 rounded-xl">
                <p class="text-sm text-blue-600 font-medium">Users Pursuing</p>
                <p class="text-2xl font-bold text-blue-900">{{ number_format($career['users_pursuing']) }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded-xl">
                <p class="text-sm text-green-600 font-medium">Avg Salary</p>
                <p class="text-2xl font-bold text-green-900">{{ $career['avg_salary'] }}</p>
            </div>
        </div>

        <div class="space-y-3 mb-6">
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Required Skills:</span>
                <span class="font-medium text-gray-900">{{ $career['required_skills'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Avg Completion:</span>
                <span class="font-medium text-gray-900">{{ $career['avg_completion_time'] }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-600">Market Demand:</span>
                <span class="px-2 py-1 {{ $career['demand'] == 'Very High' ? 'bg-red-100 text-red-800' : 'bg-orange-100 text-orange-800' }} text-xs font-medium rounded">
                    {{ $career['demand'] }}
                </span>
            </div>
        </div>

        <div class="flex items-center justify-between pt-4 border-t border-gray-200">
            <div class="flex items-center space-x-2">
                <button class="text-blue-600 hover:text-blue-800 transition-colors" title="View Details">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                </button>
                <button class="text-green-600 hover:text-green-800 transition-colors" title="Edit Career">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </button>
                <button class="text-red-600 hover:text-red-800 transition-colors" title="Delete Career">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            </div>
            <button class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-300">
                View Roadmap
            </button>
        </div>
    </div>
    @endforeach
</div>

<!-- Career Statistics -->
<div class="mt-8">
    <h3 class="text-xl font-bold text-gray-900 mb-6">Career Statistics</h3>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 rounded-2xl text-white">
            <h4 class="font-semibold mb-2">Total Careers</h4>
            <p class="text-3xl font-bold">{{ count($data['careers']) }}</p>
        </div>
        <div class="bg-gradient-to-r from-green-500 to-green-600 p-6 rounded-2xl text-white">
            <h4 class="font-semibold mb-2">Active Learners</h4>
            <p class="text-3xl font-bold">{{ number_format(array_sum(array_column($data['careers'], 'users_pursuing'))) }}</p>
        </div>
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-6 rounded-2xl text-white">
            <h4 class="font-semibold mb-2">Avg Skills Required</h4>
            <p class="text-3xl font-bold">{{ round(array_sum(array_column($data['careers'], 'required_skills')) / count($data['careers'])) }}</p>
        </div>
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6 rounded-2xl text-white">
            <h4 class="font-semibold mb-2">High Demand Careers</h4>
            <p class="text-3xl font-bold">{{ count(array_filter($data['careers'], function($career) { return $career['demand'] == 'Very High'; })) }}</p>
        </div>
    </div>
</div>
@endsection