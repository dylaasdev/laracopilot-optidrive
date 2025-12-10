@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/20 via-purple-900/20 to-indigo-900/20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center fade-in">
            <div class="mb-8">
                <div class="inline-flex items-center bg-gradient-to-r from-blue-100 to-purple-100 rounded-full px-6 py-3 mb-6">
                    <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent font-semibold text-sm">🚀 AI-Powered Learning Platform</span>
                </div>
            </div>
            
            <h1 class="text-5xl md:text-7xl font-bold mb-6">
                <span class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 bg-clip-text text-transparent">Master Skills</span><br>
                <span class="text-gray-900">Shape Your Future</span>
            </h1>
            
            <p class="text-xl md:text-2xl text-gray-600 mb-8 max-w-3xl mx-auto leading-relaxed">
                Create personalized learning roadmaps, track your skill progression, and accelerate your career growth with AI-powered insights and analytics.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-12">
                <button class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-4 rounded-xl text-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all duration-300 shadow-2xl hover:shadow-blue-500/25 pulse-glow">
                    Start Your Journey
                </button>
                <button class="bg-white text-gray-700 px-8 py-4 rounded-xl text-lg font-semibold border-2 border-gray-200 hover:border-blue-300 hover:bg-blue-50 transition-all duration-300 shadow-lg">
                    Watch Demo
                </button>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-16">
                @foreach($data['stats'] as $stat)
                <div class="text-center fade-in">
                    <div class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-2">{{ $stat['number'] }}</div>
                    <div class="text-gray-600 font-medium">{{ $stat['label'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <!-- Floating Elements -->
    <div class="absolute top-20 left-10 w-20 h-20 bg-gradient-to-r from-blue-400 to-purple-400 rounded-full opacity-20 animate-bounce"></div>
    <div class="absolute bottom-20 right-10 w-16 h-16 bg-gradient-to-r from-purple-400 to-pink-400 rounded-full opacity-20 animate-pulse"></div>
    <div class="absolute top-1/2 right-20 w-12 h-12 bg-gradient-to-r from-indigo-400 to-blue-400 rounded-full opacity-20 animate-bounce delay-1000"></div>
</section>

<!-- Features Section -->
<section id="features" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 fade-in">
            <div class="inline-flex items-center bg-gradient-to-r from-blue-100 to-purple-100 rounded-full px-6 py-3 mb-6">
                <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent font-semibold text-sm">✨ Platform Features</span>
            </div>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Everything You Need to <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Excel</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Our comprehensive platform combines AI-powered assessments, personalized learning paths, and advanced analytics to accelerate your professional growth.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($data['features'] as $index => $feature)
            <div class="card-hover bg-gradient-to-br from-white to-gray-50 p-8 rounded-2xl shadow-lg border border-gray-100 fade-in">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-500 rounded-2xl flex items-center justify-center mb-6">
                    @if($feature['icon'] == 'brain')
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    @elseif($feature['icon'] == 'route')
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                        </svg>
                    @elseif($feature['icon'] == 'folder')
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    @elseif($feature['icon'] == 'chart')
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    @elseif($feature['icon'] == 'target')
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    @else
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    @endif
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">{{ $feature['title'] }}</h3>
                <p class="text-gray-600 leading-relaxed">{{ $feature['description'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Roadmaps Section -->
<section id="roadmaps" class="py-20 bg-gradient-to-br from-blue-50 to-purple-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 fade-in">
            <div class="inline-flex items-center bg-gradient-to-r from-blue-100 to-purple-100 rounded-full px-6 py-3 mb-6">
                <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent font-semibold text-sm">🗺️ Learning Roadmaps</span>
            </div>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Your Path to <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Success</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Get personalized learning roadmaps tailored to your current skills and career aspirations. Track your progress and stay motivated throughout your journey.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="fade-in">
                <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Sample Roadmap: Full Stack Developer</h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">HTML & CSS Fundamentals</p>
                                <p class="text-sm text-gray-500">Completed</p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-4">
                            <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">JavaScript ES6+</p>
                                <p class="text-sm text-gray-500">Completed</p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-4">
                            <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                <div class="w-3 h-3 bg-white rounded-full"></div>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-900">React.js Framework</p>
                                <p class="text-sm text-gray-500">In Progress - 65%</p>
                                <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                    <div class="bg-blue-500 h-2 rounded-full" style="width: 65%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center space-x-4">
                            <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                <div class="w-3 h-3 bg-gray-500 rounded-full"></div>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-500">Node.js & Express</p>
                                <p class="text-sm text-gray-400">Upcoming</p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-4">
                            <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                                <div class="w-3 h-3 bg-gray-500 rounded-full"></div>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-500">Database Design</p>
                                <p class="text-sm text-gray-400">Upcoming</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 p-4 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-900">Overall Progress</p>
                                <p class="text-sm text-gray-600">3 of 8 milestones completed</p>
                            </div>
                            <div class="text-right">
                                <p class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">37%</p>
                            </div>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3 mt-3">
                            <div class="bg-gradient-to-r from-blue-500 to-purple-500 h-3 rounded-full" style="width: 37%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="fade-in">
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 card-hover">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-green-400 to-blue-500 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">Smart Skill Assessment</h4>
                                <p class="text-gray-600 text-sm">AI evaluates your current abilities and identifies knowledge gaps</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 card-hover">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-purple-400 to-pink-500 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">Personalized Learning Path</h4>
                                <p class="text-gray-600 text-sm">Custom roadmap based on your goals and learning style</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 card-hover">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 bg-gradient-to-r from-orange-400 to-red-500 rounded-xl flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">Progress Tracking</h4>
                                <p class="text-gray-600 text-sm">Real-time analytics and milestone achievements</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Analytics Section -->
<section id="analytics" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 fade-in">
            <div class="inline-flex items-center bg-gradient-to-r from-blue-100 to-purple-100 rounded-full px-6 py-3 mb-6">
                <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent font-semibold text-sm">📊 Progress Analytics</span>
            </div>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Track Your <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Growth</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Get detailed insights into your learning progress with comprehensive analytics, skill gap analysis, and career readiness metrics.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 fade-in">
                <div class="bg-gradient-to-br from-white to-gray-50 p-8 rounded-2xl shadow-xl border border-gray-100">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Skill Progress Overview</h3>
                    <div class="space-y-6">
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-medium text-gray-900">JavaScript</span>
                                <span class="text-sm font-medium text-blue-600">85%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full" style="width: 85%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-medium text-gray-900">React.js</span>
                                <span class="text-sm font-medium text-purple-600">72%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-gradient-to-r from-purple-500 to-purple-600 h-3 rounded-full" style="width: 72%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-medium text-gray-900">Node.js</span>
                                <span class="text-sm font-medium text-green-600">58%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-gradient-to-r from-green-500 to-green-600 h-3 rounded-full" style="width: 58%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="font-medium text-gray-900">Database Design</span>
                                <span class="text-sm font-medium text-orange-600">45%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-gradient-to-r from-orange-500 to-orange-600 h-3 rounded-full" style="width: 45%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6 fade-in">
                <div class="bg-gradient-to-br from-blue-500 to-purple-600 p-6 rounded-2xl text-white shadow-xl">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-bold text-lg">Career Match</h4>
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <div class="text-3xl font-bold mb-2">78%</div>
                    <p class="text-blue-100">Ready for Full Stack Developer role</p>
                </div>

                <div class="bg-gradient-to-br from-white to-gray-50 p-6 rounded-2xl shadow-lg border border-gray-100">
                    <h4 class="font-bold text-gray-900 mb-4">Learning Streak</h4>
                    <div class="text-3xl font-bold text-green-600 mb-2">23 Days</div>
                    <p class="text-gray-600 text-sm">Keep it up! You're on fire 🔥</p>
                </div>

                <div class="bg-gradient-to-br from-white to-gray-50 p-6 rounded-2xl shadow-lg border border-gray-100">
                    <h4 class="font-bold text-gray-900 mb-4">Next Milestone</h4>
                    <p class="text-gray-600 text-sm mb-3">Complete React Advanced Patterns</p>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-gradient-to-r from-blue-500 to-purple-500 h-2 rounded-full" style="width: 65%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">65% complete</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 fade-in">
            <div class="inline-flex items-center bg-gradient-to-r from-blue-100 to-purple-100 rounded-full px-6 py-3 mb-6">
                <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent font-semibold text-sm">💬 Success Stories</span>
            </div>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                What Our <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Learners Say</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Join thousands of professionals who have transformed their careers with SkillPath's personalized learning approach.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($data['testimonials'] as $testimonial)
            <div class="bg-white p-8 rounded-2xl shadow-xl border border-gray-100 card-hover fade-in">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold mr-4">
                        {{ $testimonial['avatar'] }}
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">{{ $testimonial['name'] }}</h4>
                        <p class="text-gray-600 text-sm">{{ $testimonial['role'] }}</p>
                    </div>
                </div>
                <p class="text-gray-700 leading-relaxed mb-6">"{{ $testimonial['content'] }}"</p>
                <div class="flex text-yellow-400">
                    @for($i = 0; $i < 5; $i++)
                    <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                        <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                    </svg>
                    @endfor
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section id="contact" class="py-20 bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="fade-in">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Ready to Transform Your Career?
            </h2>
            <p class="text-xl text-blue-100 mb-8 max-w-3xl mx-auto">
                Join thousands of professionals who are already building their dream careers with personalized skill roadmaps and AI-powered insights.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-12">
                <button class="bg-white text-blue-600 px-8 py-4 rounded-xl text-lg font-semibold hover:bg-gray-50 transition-all duration-300 shadow-2xl hover:shadow-white/25">
                    Start Free Trial
                </button>
                <button class="border-2 border-white text-white px-8 py-4 rounded-xl text-lg font-semibold hover:bg-white hover:text-blue-600 transition-all duration-300">
                    Book a Demo
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div>
                    <div class="text-3xl font-bold text-white mb-2">Free</div>
                    <div class="text-blue-100">14-day trial</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-white mb-2">24/7</div>
                    <div class="text-blue-100">AI support</div>
                </div>
                <div>
                    <div class="text-3xl font-bold text-white mb-2">∞</div>
                    <div class="text-blue-100">Skill possibilities</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection