@extends('layouts.admin')

@section('page-title', 'Roadmaps Management')
@section('page-description', 'Monitor user learning roadmaps and progress tracking')

@section('content')
<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="relative">
                <input type="text" placeholder="Search roadmaps..." 
                       class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <select class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option>All Statuses</option>
                <option>In Progress</option>
                <option>Near Completion</option>
                <option>Completed</option>
            </select>
        </div>
        <button class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2 rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-300 shadow-lg">
            Generate Report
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
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Skills Progress</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Overall Progress</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Est. Completion</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Status</th>
                    <th class="text-left py-4 px-6 font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data['roadmaps'] as $roadmap)
                <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                    <td class="py-4 px-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center">
                                <span class="text-white font-medium text-sm">{{ substr($roadmap['user'], 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $roadmap['user'] }}</p>
                                <p class="text-sm text-gray-500">ID: #{{ $roadmap['id'] }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                            {{ $roadmap['career'] }}
                        </span>
                    </td>
                    <td class="py-4 px-6">
                        <div class="text-sm text-gray-700">
                            <p>{{ $roadmap['completed_skills'] }}/{{ $roadmap['total_skills'] }} completed</p>
                            <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                <div class="bg-gradient-to-r from-green-400 to-green-600 h-2 rounded-full" style="width: {{ ($roadmap['completed_skills'] / $roadmap['total_skills']) * 100 }}%"></div>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center space-x-2">
                            <div class="flex-1 bg-gray-200 rounded-full h-3 max-w-24">
                                <div class="bg-gradient-to-r from-blue-500 to-purple-500 h-3 rounded-full" style="width: {{ $roadmap['progress'] }}%"></div>
                            </div>
                            <span class="text-sm font-medium text-gray-700">{{ $roadmap['progress'] }}%</span>
                        </div>
                    </td>
                    <td class="py-4 px-6 text-gray-700">{{ date('M j, Y', strtotime($roadmap['estimated_completion'])) }}</td>
                    <td class="py-4 px-6">
                        <span class="px-3 py-1 {{ $roadmap['status'] == 'near_completion' ? 'bg-orange-100 text-orange-800' : 'bg-blue-100 text-blue-800' }} text-xs font-medium rounded-full">
                            {{ ucfirst(str_replace('_', ' ', $roadmap['status'])) }}
                        </span>
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center space-x-2">
                            <button class="text-blue-600 hover:text-blue-800 transition-colors" title="View Roadmap">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                </svg>
                            </button>
                            <button class="text-green-600 hover:text-green-800 transition-colors" title="Edit Roadmap">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <button class="text-purple-600 hover:text-purple-800 transition-colors" title="Send Reminder">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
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
                Showing <span class="font-medium">1</span> to <span class="font-medium">{{ count($data['roadmaps']) }}</span> of <span class="font-medium">{{ count($data['roadmaps']) }}</span> results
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

<!-- Progress Analytics -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
    <!-- Progress Distribution -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-6">Progress Distribution</h3>
        <div class="h-80">
            <canvas id="progressChart" width="400" height="300"></canvas>
        </div>
    </div>

    <!-- Roadmap Stats -->
    <div class="space-y-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 rounded-2xl text-white">
            <h4 class="font-semibold mb-2">Active Roadmaps</h4>
            <p class="text-3xl font-bold">{{ count($data['roadmaps']) }}</p>
            <p class="text-blue-100 text-sm">Currently being followed</p>
        </div>
        
        <div class="bg-gradient-to-r from-green-500 to-green-600 p-6 rounded-2xl text-white">
            <h4 class="font-semibold mb-2">Average Progress</h4>
            <p class="text-3xl font-bold">{{ round(array_sum(array_column($data['roadmaps'], 'progress')) / count($data['roadmaps'])) }}%</p>
            <p class="text-green-100 text-sm">Across all roadmaps</p>
        </div>

        <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6 rounded-2xl text-white">
            <h4 class="font-semibold mb-2">Near Completion</h4>
            <p class="text-3xl font-bold">{{ count(array_filter($data['roadmaps'], function($r) { return $r['status'] == 'near_completion'; })) }}</p>
            <p class="text-orange-100 text-sm">Roadmaps above 80%</p>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Progress Distribution Chart
    const progressCtx = document.getElementById('progressChart').getContext('2d');
    new Chart(progressCtx, {
        type: 'bar',
        data: {
            labels: ['-25%', '26-50%', '51-75%', '76-100%'],
            datasets: [{
                label: 'Number of Roadmaps',
                data: [1, 1, 1, 1],
                backgroundColor: [
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(245, 158, 11, 0.8)',
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(16, 185, 129, 0.8)'
                ],
                borderWidth: 0,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
});
</script>
@endsection