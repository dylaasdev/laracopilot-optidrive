@extends('layouts.admin')

@section('page-title', 'Skills Management')
@section('page-description', 'Manage platform skills and their categories')

@section('content')
<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="relative">
                <input type="text" placeholder="Search skills..." 
                       class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <select class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option>All Categories</option>
                @foreach($data['categories'] as $category)
                <option>{{ $category }}</option>
                @endforeach
            </select>
        </div>
        <button class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2 rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-300 shadow-lg">
            Add New Skill
        </button>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
                <tr>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Skill</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Category</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Difficulty</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Users Learning</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Avg Proficiency</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Growth</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Status</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['skills'] as $skill)
                <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                    <td class="py-4 px-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-lg flex items-center justify-center">
                                <span class="text-white font-medium text-sm">{{ substr($skill['name'], 0, 2) }}</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $skill['name'] }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="px-3 py-1 bg-purple-100 text-purple-800 text-sm font-medium rounded-full">
                            {{ $skill['category'] }}
                        </span>
                    </td>
                    <td class="py-4 px-6">
                        <span class="px-3 py-1 {{ $skill['difficulty'] == 'Beginner' ? 'bg-green-100 text-green-800' : ($skill['difficulty'] == 'Intermediate' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }} text-sm font-medium rounded-full">
                            {{ $skill['difficulty'] }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-gray-700 font-medium">{{ number_format($skill['users_count']) }}</td>
                    <td class="py-4 px-6">
                        <div class="flex items-center space-x-2">
                            <div class="flex-1 bg-gray-200 rounded-full h-2 max-w-20">
                                <div class="bg-gradient-to-r from-green-400 to-green-600 h-2 rounded-full" style="width: {{ $skill['avg_proficiency'] }}%"></div>
                            </div>
                            <span class="text-sm font-medium text-gray-700">{{ $skill['avg_proficiency'] }}%</span>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="text-green-600 font-medium text-sm">{{ $skill['growth'] }}</span>
                    </td>
                    <td class="py-4 px-6">
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                            {{ ucfirst($skill['status']) }}
                        </span>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center space-x-2">
                            <button class="text-blue-600 hover:text-blue-800 transition-colors" title="View Details">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                            <button class="text-green-600 hover:text-green-800 transition-colors" title="Edit Skill">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button class="text-red-600 hover:text-red-800 transition-colors" title="Delete Skill">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        <div class="flex items-center justify-between">
            <p class="text-sm text-gray-700">
                Showing <span class="font-medium">1</span> to <span class="font-medium">{{ count($data['skills']) }}</span> of <span class="font-medium">{{ count($data['skills']) }}</span> results
            </p>
            <div class="flex items-center space-x-2">
                <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                    Previous
                </button>
                <button class="px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700">
                    1
                </button>
                <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                    Next
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Skill Categories Overview -->
<div class="mt-8">
    <h3 class="text-xl font-bold text-gray-900 mb-6">Skill Categories Overview</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($data['categories'] as $index => $category)
        @php
            $colors = ['blue', 'purple', 'green', 'orange', 'red', 'indigo', 'pink', 'yellow'];
            $color = $colors[$index % count($colors)];
        @endphp
        <div class="bg-gradient-to-r from-{{ $color }}-500 to-{{ $color }}-600 p-6 rounded-2xl text-white card-hover">
            <h4 class="font-semibold mb-2">{{ $category }}</h4>
            <p class="text-3xl font-bold">{{ count(array_filter($data['skills'], function($skill) use ($category) { return $skill['category'] == $category; })) }}</p>
            <p class="text-{{ $color }}-100 text-sm">skills available</p>
        </div>
        @endforeach
    </div>
</div>
@endsection