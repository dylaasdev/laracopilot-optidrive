@extends('layouts.admin')

@section('page-title', 'Projects Management')
@section('page-description', 'Monitor user projects and portfolio development')

@section('content')
<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center space-x-4">
            <div class="relative">
                <input type="text" placeholder="Search projects..." 
                       class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <select class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option>All Statuses</option>
                <option>Completed</option>
                <option>In Progress</option>
                <option>Planned</option>
            </select>
        </div>
        <button class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2 rounded-lg font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-300 shadow-lg">
            Export Projects
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    @foreach($data['projects'] as $project)
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 card-hover">
        <div class="flex items-start justify-between mb-4">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">{{ $project['title'] }}</h3>
                    <p class="text-gray-600 text-sm">by {{ $project['user'] }}</p>
                </div>
            </div>
            <span class="px-3 py-1 {{ $project['status'] == 'completed' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }} text-xs font-medium rounded-full">
                {{ ucfirst(str_replace('_', ' ', $project['status'])) }}
            </span>
        </div>

        <p class="text-gray-700 text-sm mb-4 leading-relaxed">{{ $project['description'] }}</p>

        <div class="mb-4">
            <p class="text-sm font-medium text-gray-700 mb-2">Skills Demonstrated:</p>
            <div class="flex flex-wrap gap-2">
                @foreach($project['skills'] as $skill)
                <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs font-medium rounded">{{ $skill }}</span>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-between pt-4 border-t border-gray-200">
            <div class="flex items-center space-x-3">
                @if($project['has_url'])
                    <a href="{{ $project['url'] }}" target="_blank" class="text-blue-600 hover:text-blue-800 transition-colors" title="View Project">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                    </a>
                @else
                    <span class="text-gray-400" title="No URL available">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                        </svg>
                    </span>
                @endif
                <button class="text-green-600 hover:text-green-800 transition-colors" title="Edit Project">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </button>
                <button class="text-red-600 hover:text-red-800 transition-colors" title="Delete Project">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            </div>
            <p class="text-sm text-gray-500">{{ date('M j, Y', strtotime($project['created_at'])) }}</p>
        </div>
    </div>
    @endforeach
</div>

<!-- Project Statistics -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-8">
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 rounded-2xl text-white">
        <h4 class="font-semibold mb-2">Total Projects</h4>
        <p class="text-3xl font-bold">{{ count($data['projects']) }}</p>
    </div>
    <div class="bg-gradient-to-r from-green-500 to-green-600 p-6 rounded-2xl text-white">
        <h4 class="font-semibold mb-2">Completed</h4>
        <p class="text-3xl font-bold">{{ count(array_filter($data['projects'], function($p) { return $p['status'] == 'completed'; })) }}</p>
    </div>
    <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6 rounded-2xl text-white">
        <h4 class="font-semibold mb-2">With URLs</h4>
        <p class="text-3xl font-bold">{{ count(array_filter($data['projects'], function($p) { return $p['has_url']; })) }}</p>
    </div>
    <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-6 rounded-2xl text-white">
        <h4 class="font-semibold mb-2">Avg Skills</h4>
        <p class="text-3xl font-bold">{{ round(array_sum(array_map(function($p) { return count($p['skills']); }, $data['projects'])) / count($data['projects'])) }}</p>
    </div>
</div>

<!-- Skills Usage Chart -->
<div class="mt-8">
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-6">Most Used Skills in Projects</h3>
        <div class="h-80">
            <canvas id="skillsChart" width="400" height="300"></canvas>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Skills Usage Chart
    const skillsCtx = document.getElementById('skillsChart').getContext('2d');
    
    // Count skill usage
    const skillCounts = {};
    @foreach($data['projects'] as $project)
        @foreach($project['skills'] as $skill)
            skillCounts['{{ $skill }}'] = (skillCounts['{{ $skill }}'] || 0) + 1;
        @endforeach
    @endforeach
    
    const sortedSkills = Object.entries(skillCounts).sort((a, b) => b[1] - a[1]).slice(0, 8);
    
    new Chart(skillsCtx, {
        type: 'horizontalBar',
        data: {
            labels: sortedSkills.map(s => s[0]),
            datasets: [{
                label: 'Projects Using Skill',
                data: sortedSkills.map(s => s[1]),
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(147, 51, 234, 0.8)',
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(245, 158, 11, 0.8)',
                    'rgba(239, 68, 68, 0.8)',
                    'rgba(99, 102, 241, 0.8)',
                    'rgba(236, 72, 153, 0.8)',
                    'rgba(34, 197, 94, 0.8)'
                ],
                borderWidth: 0,
                borderRadius: 6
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
                x: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                y: {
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