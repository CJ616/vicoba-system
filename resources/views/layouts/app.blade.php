<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VICOBA Admin | @yield('title', 'Dashboard')</title>
    <!-- Tailwind CSS (CDN for UI Prototyping) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#22c55e',
                            600: '#16a34a',
                            900: '#14532d',
                            950: '#052e16',
                        },
                        darkglass: 'rgba(15, 23, 42, 0.65)',
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'Arial', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.2); }
    </style>
</head>
<body class="bg-slate-950 text-slate-200 h-screen overflow-hidden flex selection:bg-brand-500 selection:text-white">

    <!-- Ambient Background Glows -->
    <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-brand-900/20 blur-[120px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[30%] h-[30%] rounded-full bg-indigo-900/20 blur-[100px]"></div>
    </div>

    <!-- Sidebar (Glassmorphism) -->
    <aside class="w-64 h-full bg-darkglass backdrop-blur-xl border-r border-slate-800/60 flex flex-col transition-all duration-300 relative z-20">
        <div class="p-6 border-b border-slate-800/60 flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-500 to-emerald-700 flex items-center justify-center shadow-lg shadow-brand-500/30">
                <i class="fa-solid fa-leaf text-white text-lg"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-white to-slate-400">VICOBA</h1>
                <p class="text-xs text-brand-500 font-medium tracking-wider uppercase">System</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-brand-500/10 text-brand-500 border border-brand-500/20 hover:bg-brand-500/20 transition-all duration-200">
                <i class="fa-solid fa-gauge-high w-5 text-center"></i>
                <span class="font-medium">Dashboard</span>
            </a>
            
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider pt-4 pb-2 px-4 shadow-sm">Operations</p>
            
            <a href="{{ route('loans.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all duration-200">
                <i class="fa-solid fa-file-invoice-dollar w-5 text-center transition-transform group-hover:scale-110"></i>
                <span class="font-medium">Loan Approvals</span>
                <span class="ml-auto bg-rose-500/20 py-0.5 px-2 rounded-full text-xs font-bold text-rose-400 border border-rose-500/20">3</span>
            </a>
            
            <a href="{{ route('shares.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all duration-200 group">
                <i class="fa-solid fa-piggy-bank w-5 text-center transition-transform group-hover:scale-110"></i>
                <span class="font-medium">Shares & Ledger</span>
            </a>

            <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all duration-200 group">
                <i class="fa-solid fa-scale-balanced w-5 text-center transition-transform group-hover:scale-110"></i>
                <span class="font-medium">Fines & Penalties</span>
            </a>
            
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider pt-4 pb-2 px-4 shadow-sm">System</p>

            <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all duration-200 group">
                <i class="fa-solid fa-users w-5 text-center transition-transform group-hover:scale-110"></i>
                <span class="font-medium">Members</span>
            </a>

            <a href="#" class="flex items-center space-x-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800/50 transition-all duration-200 group">
                <i class="fa-solid fa-gear w-5 text-center transition-transform group-hover:scale-110"></i>
                <span class="font-medium">Settings (Rate: 10%)</span>
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800/60">
            <div class="flex items-center space-x-3 w-full p-2 bg-slate-900/50 rounded-xl border border-slate-700/50 backdrop-blur-md">
                <img src="https://i.pravatar.cc/150?img=11" alt="Profile" class="w-10 h-10 rounded-full border-2 border-brand-500/50 object-cover">
                <div class="flex-1 overflow-hidden">
                    <p class="text-sm font-semibold text-white truncate">Chairperson CJ</p>
                    <p class="text-xs text-slate-400 truncate text-emerald-400/80">Admin • Online</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full mt-3 py-2 text-sm text-slate-400 hover:text-rose-400 hover:bg-rose-500/10 rounded-lg transition-colors flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col relative h-full overflow-hidden z-10 w-full">
        <!-- Topbar -->
        <header class="h-20 border-b border-white/5 bg-slate-950/40 backdrop-blur-xl flex items-center justify-between px-8 z-30">
            <h2 class="text-2xl font-semibold text-white tracking-tight">@yield('header', 'Dashboard Overview')</h2>
            
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 transform -translate-y-1/2 text-slate-500 text-sm"></i>
                    <input type="text" placeholder="Search members, loans..." class="bg-slate-900/80 border border-slate-700/50 text-sm rounded-full pl-9 pr-4 py-2 text-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-500/50 focus:border-brand-500/50 transition-all w-64 placeholder-slate-500">
                </div>
                <button class="w-10 h-10 rounded-full bg-slate-900/80 border border-slate-700/50 flex items-center justify-center text-slate-400 hover:text-white hover:border-slate-600 transition-all relative">
                    <i class="fa-regular fa-bell"></i>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-brand-500 rounded-full animate-ping"></span>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-brand-500 rounded-full"></span>
                </button>
            </div>
        </header>

        <!-- Dynamic View -->
        <div class="flex-1 overflow-y-auto p-8 relative">
            @yield('content')
        </div>
    </main>

</body>
</html>
