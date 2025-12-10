<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillPath Admin - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .login-card { backdrop-filter: blur(20px); }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <div class="login-card bg-white/90 backdrop-blur-md rounded-2xl shadow-2xl p-8 border border-white/20">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 mb-2">SkillPath Admin</h1>
                <p class="text-gray-600">Sign in to your admin dashboard</p>
            </div>

            @if($errors->has('credentials'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    {{ $errors->first('credentials') }}
                </div>
            @endif

            <form method="POST" action="/admin/login" class="space-y-6">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" id="email" name="email" required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                           placeholder="Enter your email">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" id="password" name="password" required 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                           placeholder="Enter your password">
                </div>

                <button type="submit" 
                        class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-4 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                    Sign In
                </button>
            </form>

            <div class="mt-8 p-6 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl">
                <h3 class="font-semibold text-gray-900 mb-4 text-center">Demo Credentials</h3>
                <div class="space-y-3 text-sm">
                    @foreach($credentials as $cred)
                    <div class="bg-white p-3 rounded-lg border border-gray-200">
                        <div class="font-medium text-gray-900">{{ $cred['name'] }} ({{ $cred['role'] }})</div>
                        <div class="text-gray-600">Email: {{ $cred['email'] }}</div>
                        <div class="text-gray-600">Password: {{ $cred['password'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800 transition-colors duration-300 font-medium">
                    ← Back to Website
                </a>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Add click to copy functionality for credentials
            $('.bg-white.p-3').click(function() {
                const email = $(this).find('div:nth-child(2)').text().replace('Email: ', '');
                const password = $(this).find('div:nth-child(3)').text().replace('Password: ', '');
                
                $('#email').val(email);
                $('#password').val(password);
                
                $(this).addClass('ring-2 ring-blue-500');
                setTimeout(() => {
                    $(this).removeClass('ring-2 ring-blue-500');
                }, 1000);
            });

            // Form validation
            $('form').submit(function(e) {
                const email = $('#email').val();
                const password = $('#password').val();
                
                if (!email || !password) {
                    e.preventDefault();
                    alert('Please fill in all fields');
                }
            });
        });
    </script>
</body>
</html>