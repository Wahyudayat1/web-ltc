<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - LTC Indonesia</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-gradient { background: linear-gradient(135deg, #000000 0%, rgba(255,140,0,0.1) 50%, #000000 100%); }
    </style>
</head>
<body class="bg-gradient min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <div class="bg-black/50 border border-orange-500/20 backdrop-blur-sm rounded-2xl p-8 shadow-2xl">
            <!-- Logo and Title -->
            <div class="text-center mb-8">
                <img src="/uploads/logo-ltc/ltc-logo.png" alt="LTC Indonesia" class="h-16 w-16 mx-auto mb-4">
                <h1 class="text-2xl font-bold text-white mb-2">Admin</h1>
                <p class="text-gray-400">LTC Indonesia</p>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-green-500/20 border border-green-500/30 text-green-300 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-red-500/20 border border-red-500/30 text-red-300 px-4 py-3 rounded-lg">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-6">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}"
                           class="w-full px-4 py-3 bg-black/30 border border-orange-500/30 rounded-lg focus:outline-none focus:border-orange-500 text-white placeholder-gray-400"
                           placeholder="admin@ltc.or.id"
                           required>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="w-full px-4 py-3 bg-black/30 border border-orange-500/30 rounded-lg focus:outline-none focus:border-orange-500 text-white placeholder-gray-400"
                           placeholder="••••••••"
                           required>
                </div>

                <button type="submit" 
                        class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white py-3 rounded-lg font-medium hover:from-orange-600 hover:to-orange-700 transition-all duration-300 transform hover:scale-105">
                    Login
                </button>
            </form>

            <div class="mt-8 text-center">
                <a href="{{ route('home') }}" class="text-orange-400 hover:text-orange-300 text-sm">
                    ← Kembali ke Website
                </a>
            </div>

            <!-- Demo Credentials -->
            <div class="mt-6 p-4 bg-orange-500/10 border border-orange-500/20 rounded-lg">
                <p class="text-xs text-gray-400 text-center mb-2">Demo Credentials:</p>
                <p class="text-xs text-orange-300 text-center">Email: admin@ltc.or.id</p>
                <p class="text-xs text-orange-300 text-center">Password: admin123</p>
            </div>
        </div>
    </div>
</body>
</html>