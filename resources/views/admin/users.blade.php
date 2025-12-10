@extends('layouts.admin')

@section('page-title', 'Users Management')
@section('page-description', 'Manage platform users and their learning progress')

@section('content')
<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="relative">
                <input type="text" placeholder="Search users..." 
                       class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <select class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option>All Careers</option>
                <option>Data Scientist</option>
                <option>Full Stack Developer</option>
                <option>UX Designer</option>
                <option>DevOps Engineer</option>
            </select>
        </div>
        <button class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2 rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-300 shadow-lg">
            Add New User
        </button>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gradient-to-r from-gray-50 to-blue-50">
                <tr>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">User</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Career Path</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Skills</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Projects</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Progress</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Joined</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Status</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['users'] as $user)
                <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                    <td class="py-4 px-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center">
                                <span class="text-white font-medium">{{ substr($user['name'], 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $user['name'] }}</p>
                                <p class="text-sm text-gray-500">{{ $user['email'] }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                            {{ $user['career'] }}
                        </span>
                    </td>
                    <td class="py-4 px-6 text-gray-700">{{ $user['skills_count'] }} skills</td>
                    <td class="py-4 px-6 text-gray-700">{{ $user['projects_count'] }} projects</td>
                    <td class="py-4 px-6">
                        <div class="flex items-center space-x-2">
                            <div class="flex-1 bg-gray-200 rounded-full h-2 max-w-24">
                                <div class="bg-gradient-to-r from-blue-500 to-purple-500 h-2 rounded-full" style="width: {{ $user['progress'] }}%"></div>
                            </div>
                            <span class="text-sm font-medium text-gray-700">{{ $user['progress'] }}%</span>
                        </div>
                    </td>
                    <td class="py-4 px-6 text-gray-700">{{ date('M j, Y', strtotime($user['joined'])) }}</td>
                    <td class="py-4 px-6">
                        <span class="px-3 py-1 {{ $user['status'] == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} text-xs font-medium rounded-full">
                            {{ ucfirst($user['status']) }}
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
                            <button class="text-green-600 hover:text-green-800 transition-colors" title="Edit User">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button class="text-red-600 hover:text-red-800 transition-colors" title="Delete User">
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
                Showing <span class="font-medium">1</span> to <span class="font-medium">4</span> of <span class="font-medium">{{ count($data['users']) }}</span> results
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

<!-- Quick Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-8">
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 rounded-2xl text-white">
        <h4 class="font-semibold mb-2">Active Users</h4>
        <p class="text-3xl font-bold">{{ count(array_filter($data['users'], function($user) { return $user['status'] == 'active'; })) }}</p>
    </div>
    <div class="bg-gradient-to-r from-green-500 to-green-600 p-6 rounded-2xl text-white">
        <h4 class="font-semibold mb-2">Avg Progress</h4>
        <p class="text-3xl font-bold">{{ round(array_sum(array_column($data['users'], 'progress')) / count($data['users'])) }}%</p>
    </div>
    <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-6 rounded-2xl text-white">
        <h4 class="font-semibold mb-2">Total Skills</h4>
        <p class="text-3xl font-bold">{{ array_sum(array_column($data['users'], 'skills_count')) }}</p>
    </div>
    <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6 rounded-2xl text-white">
        <h4 class="font-semibold mb-2">Total Projects</h4>
        <p class="text-3xl font-bold">{{ array_sum(array_column($data['users'], 'projects_count')) }}</p>
    </div>
</div>
@endsection