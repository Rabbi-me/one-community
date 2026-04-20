<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    
    <!-- Google Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f172a; /* Slate 900 */
            color: #f8fafc;
        }
        h1, h2, h3, .font-display {
            font-family: 'Outfit', sans-serif;
        }
        .glass-nav {
            background: rgba (15, 23, 42, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="antialiased min-h-screen">
    <!-- Navbar -->
    <nav class="glass-nav sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent font-display">
                        LaravelApp
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex space-x-8">
                    @if(request()->routeIs('users'))
                        <!-- Links only for Users Page -->
                        <a href="/home" class="text-slate-300 hover:text-white transition-colors duration-200 font-medium">Home</a>
                        <form action="/logout" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-slate-300 hover:text-white transition-colors duration-200 font-medium cursor-pointer">Logout</button>
                        </form>
                    @else
                        <!-- Default Links -->
                        <a href="/home" class="text-slate-300 hover:text-white transition-colors duration-200 font-medium">Home</a>
                        <a href="/about" class="text-slate-300 hover:text-white transition-colors duration-200 font-medium">About</a>
                        <a href="/contact" class="text-slate-300 hover:text-white transition-colors duration-200 font-medium font-bold text-blue-400">Contact</a>
                        <a href="/user-login" class="text-slate-300 hover:text-white transition-colors duration-200 font-medium">User Login</a>
                        @if(Auth::check() && Auth::user()->email === 'admin@gmail.com')
                            <a href="/users" class="text-slate-300 hover:text-white transition-colors duration-200 font-medium font-bold text-blue-400">View Users</a>
                        @else
                            <a href="/login?type=admin" class="text-slate-300 hover:text-white transition-colors duration-200 font-medium font-bold text-blue-400">Admin Login</a>
                        @endif
                    @endif
                </div>

                <!-- Action Button -->
                <div class="hidden md:block">
                    <button class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-2 rounded-full font-semibold transition-all shadow-lg hover:shadow-blue-500/20 active:scale-95">
                        Get Started
                    </button>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button type="button" class="text-slate-300 hover:text-white">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800 py-12 mt-12 bg-slate-900/50">
        <div class="max-w-7xl mx-auto px-4 text-center text-slate-500 text-sm">
            &copy; {{ date('Y' .  'M' .  'D') }} LaravelApp - Built with Passion.
        </div>
    </footer>
</body>
</html>
