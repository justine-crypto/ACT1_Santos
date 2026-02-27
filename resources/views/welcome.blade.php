<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Santos | Laravel Backend Activity</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>

    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
            background: radial-gradient(circle at top right, #f5300325, transparent),
                        radial-gradient(circle at bottom left, #1b1b18, #0a0a0a);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
        }
        .glass-card:hover {
            border: 1px solid rgba(245, 48, 3, 0.3);
            background: rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="text-gray-200 min-h-screen flex flex-col items-center justify-center p-6">

    <header class="w-full max-w-6xl flex justify-between items-center mb-16">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-[#f53003] rounded-xl flex items-center justify-center font-bold text-white shadow-[0_0_20px_#f53003]">S</div>
            <span class="font-bold tracking-tight text-2xl">SANTOS<span class="text-[#f53003]">.</span></span>
        </div>
        
        @if (Route::has('login'))
            <nav class="flex gap-8 text-sm font-medium items-center">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-[#f53003] hover:text-white transition-colors uppercase tracking-widest text-xs">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition-colors">Sign In</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="bg-white text-black px-6 py-2 rounded-lg font-bold hover:bg-[#f53003] hover:text-white transition-all shadow-lg">Get Started</a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <main class="w-full max-w-6xl grid lg:grid-cols-2 gap-12 items-center">
        
        <div class="space-y-8">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#f5300315] border border-[#f5300330] text-[#f53003] text-xs font-bold tracking-widest uppercase">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#f53003] opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-[#f53003]"></span>
                </span>
                Development Environment Live
            </div>
            
            <h1 class="text-6xl lg:text-8xl font-extrabold leading-[0.9] tracking-tighter">
                Backend <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#f53003] to-orange-500">Activity One</span>
            </h1>
            
            <p class="text-gray-400 text-xl leading-relaxed max-w-lg">
                Your environment is successfully configured. The database connection is established, and the application drivers are fully optimized for development.
            </p>
            
            <div class="flex gap-6 pt-4">
                <div class="glass-card p-6 rounded-2xl flex-1 group">
                    <span class="block text-gray-500 text-xs font-bold uppercase mb-1">PHP Runtime</span>
                    <span class="block text-white font-bold text-2xl group-hover:text-[#f53003]">v8.5.3</span>
                </div>
                <div class="glass-card p-6 rounded-2xl flex-1 group">
                    <span class="block text-gray-500 text-xs font-bold uppercase mb-1">Database</span>
                    <span class="block text-white font-bold text-2xl group-hover:text-green-500">Connected</span>
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="absolute -top-20 -right-20 w-64 h-64 bg-[#f53003] rounded-full blur-[120px] opacity-10"></div>
            
            <div class="glass-card p-10 rounded-[2rem] relative z-10">
                <h3 class="text-xl font-bold mb-8 flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#f53003]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    System Validation
                </h3>
                
                <div class="space-y-5">
                    <div class="flex justify-between items-center p-4 bg-white/5 rounded-2xl border border-white/5">
                        <span class="text-gray-400 font-medium">Encryption Key</span>
                        <span class="bg-green-500/20 text-green-400 px-3 py-1 rounded-lg text-[10px] font-black uppercase">Active</span>
                    </div>
                    <div class="flex justify-between items-center p-4 bg-white/5 rounded-2xl border border-white/5">
                        <span class="text-gray-400 font-medium">MySQL Driver</span>
                        <span class="bg-green-500/20 text-green-400 px-3 py-1 rounded-lg text-[10px] font-black uppercase">Verified</span>
                    </div>
                    <div class="flex justify-between items-center p-4 bg-white/5 rounded-2xl border border-white/5">
                        <span class="text-gray-400 font-medium">Project ID</span>
                        <span class="text-gray-500 text-[10px] font-mono">ACT1_SANTOS_STABLE</span>
                    </div>
                </div>

                <button class="w-full mt-10 py-4 bg-gradient-to-br from-[#f53003] to-orange-600 rounded-2xl font-bold text-white shadow-xl shadow-[#f5300330] hover:scale-[1.02] transition-transform">
                    Initialize Workspace
                </button>
            </div>
        </div>
    </main>

    <footer class="mt-24 text-gray-600 text-xs flex gap-8">
        <span>&copy; 2026 JUSTINE SANTOS</span>
        <span class="text-gray-800">|</span>
        <span>LARAVEL v{{ Illuminate\Foundation\Application::VERSION }}</span>
    </footer>

</body>
</html>