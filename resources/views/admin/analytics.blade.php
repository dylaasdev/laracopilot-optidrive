@extends('layouts.admin')

@section('page-title', 'Analytics Dashboard')
@section('page-description', 'Platform insights and performance metrics')

@section('content')
<!-- Key Metrics -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 rounded-2xl text-white card-hover">
        <h4 class="font-semibold mb-2">User Growth Rate</h4>
        <p class="text-3xl font-bold">+23.5%</p>
        <p class="text-blue-100 text-sm">vs last month</p>
    </div>
    <div class="bg-gradient-to-r from-green-500 to-green-600 p-6 rounded-2xl text-white card-hover">
        <h4 class="font-semibold mb-2">Skill Completion Rate</h4>
        <p class="text-3xl font-bold">87.2%</p>
        <p class="text-green-100 text-sm">average completion</p>
    </div>
    <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-6 rounded-2xl text-white card-hover">
        <h4 class="font-semibold mb-2">Career Match Success</h4>
        <p class="text-3xl font-bold">94.8%</p>
        <p class="text-purple-100 text-sm">successful matches</p>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <!-- User Growth Chart -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-900">User Growth Trend</h3>
            <select class="border border-gray-300 rounded-lg px-3 py-1 text-sm focus:ring-2 focus:ring-blue-500">
                <option>Last 6 Months</option>
                <option>Last Year</option>
                <option>All Time</option>
            </select>
        </div>
        <div class="h-80">
            <canvas id="userGrowthChart" width="400" height="300"></canvas>
        </div>
    </div>

    <!-- Skill Popularity Chart -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-900">Top Skills by Popularity</h3>
            <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">View All</button>
        </div>
        <div class="h-80">
            <canvas id="skillPopularityChart" width="400" height="300"></canvas>
        </div>
    </div>
</div>

<!-- Career Distribution -->
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-8">
    <h3 class="text-xl font-bold text-gray-900 mb-6">Career Path Distribution</h3>
    <div class="h-96">
        <canvas id="careerDistributionChart" width="400" height="400"></canvas>
    </div>
</div>

<!-- Detailed Analytics Tables -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Top Performing Skills -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-6">Top Performing Skills</h3>
        <div class="space-y-4">
            @foreach($data['skillPopularity'] as $skill)
            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-blue-50 rounded-xl">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-lg flex items-center justify-center">
                        <span class="text-white font-medium text-sm">{{ substr($skill['skill'], 0, 2) }}</span>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900">{{ $skill['skill'] }}</p>
                        <p class="text-sm text-gray-600">{{ $skill['percentage'] }}% of users</p>
                    </div>
                </div>
                <div class="w-24 bg-gray-200 rounded-full h-2">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-500 h-2 rounded-full" style="width: {{ $skill['percentage'] }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Learning Engagement -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-6">Learning Engagement Metrics</h3>
        <div class="space-y-6">
            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl">
                <div>
                    <p class="font-medium text-gray-900">Daily Active Users</p>
                    <p class="text-2xl font-bold text-green-600">3,247</p>
                </div>
                <div class="text-green-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
            </div>

            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-xl">
                <div>
                    <p class="font-medium text-gray-900">Avg Session Duration</p>
                    <p class="text-2xl font-bold text-blue-600">24 min</p>
                </div>
                <div class="text-blue-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>

            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl">
                <div>
                    <p class="font-medium text-gray-900">Course Completion Rate</p>
                    <p class="text-2xl font-bold text-purple-600">89.3%</p>
                </div>
                <div class="text-purple-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>

            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-orange-50 to-red-50 rounded-xl">
                <div>
                    <p class="font-medium text-gray-900">User Retention (30d)</p>
                    <p class="text-2xl font-bold text-orange-600">76.8%</p>
                </div>
                <div class="text-orange-600">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // User Growth Chart
    const userGrowthCtx = document.getElementById('userGrowthChart').getContext('2d');
    new Chart(userGrowthCtx, {
        type: 'line',
        data: {
            labels: @json(array_column($data['userGrowth'], 'month')),
            datasets: [{
                label: 'Total Users',
                data: @json(array_column($data['userGrowth'], 'users')),
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgb(59, 130, 246)',
                pointBorderColor: 'white',
                pointBorderWidth: 2,
                pointRadius: 6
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
                    beginAtZero: false,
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

    // Skill Popularity Chart
    const skillPopularityCtx = document.getElementById('skillPopularityChart').getContext('2d');
    new Chart(skillPopularityCtx, {
        type: 'horizontalBar',
        data: {
            labels: @json(array_column($data['skillPopularity'], 'skill')),
            datasets: [{
                label: 'Percentage of Users',
                data: @json(array_column($data['skillPopularity'], 'percentage')),
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(147, 51, 234, 0.8)',
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(245, 158, 11, 0.8)',
                    'rgba(239, 68, 68, 0.8)'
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

    // Career Distribution Chart
    const careerDistributionCtx = document.getElementById('careerDistributionChart').getContext('2d');
    new Chart(careerDistributionCtx, {
        type: 'doughnut',
        data: {
            labels: @json(array_column($data['careerDistribution'], 'career')),
            datasets: [{
                data: @json(array_column($data['careerDistribution'], 'count')),
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)',
                    'rgba(147, 51, 234, 0.8)',
                    'rgba(16, 185, 129, 0.8)',
                    'rgba(245, 158, 11, 0.8)',
                    'rgba(239, 68, 68, 0.8)'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });
});
</script>
@endsection