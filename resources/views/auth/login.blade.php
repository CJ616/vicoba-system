<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VICOBA | Secure Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: { 50: '#f0fdf4', 100: '#dcfce7', 500: '#22c55e', 600: '#16a34a', 900: '#14532d', 950: '#052e16' },
                        darkglass: 'rgba(15, 23, 42, 0.65)',
                    },
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap'); body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-950 text-slate-200 h-screen flex items-center justify-center relative overflow-hidden">

    <!-- Ambient Background Glows -->
    <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div class="absolute top-[10%] left-[20%] w-[30%] h-[30%] rounded-full bg-brand-900/20 blur-[120px]"></div>
        <div class="absolute bottom-[10%] right-[20%] w-[40%] h-[40%] rounded-full bg-indigo-900/20 blur-[100px]"></div>
    </div>

    <!-- Login Card -->
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-brand-500 to-emerald-700 flex items-center justify-center shadow-lg shadow-brand-500/30 mb-4">
                <i class="fa-solid fa-leaf text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-white to-slate-400">VICOBA System</h1>
            <p class="text-slate-500 text-sm mt-2">Secure access for administrative operations</p>
        </div>

        <div class="bg-darkglass backdrop-blur-xl border border-slate-800/80 rounded-2xl p-8 shadow-2xl relative">
            @if($errors->any())
                <div class="bg-rose-500/10 border border-rose-500/30 text-rose-400 text-sm rounded-lg p-4 mb-6">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest mb-2">Email Address</label>
                    <div class="relative">
                        <i class="fa-solid fa-envelope absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-500"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-slate-900 border border-slate-700/80 rounded-xl pl-11 pr-4 py-3 text-white text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/50 transition-all placeholder-slate-600" placeholder="admin@vicoba.local">
                    </div>
                </div>

                <div>
                    <div class="flex justify-between mb-2">
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-widest">Password</label>
                    </div>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 transform -translate-y-1/2 text-slate-500"></i>
                        <input type="password" name="password" required class="w-full bg-slate-900 border border-slate-700/80 rounded-xl pl-11 pr-4 py-3 text-white text-sm focus:outline-none focus:ring-2 focus:ring-brand-500/50 transition-all placeholder-slate-600" placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 bg-slate-900 border-slate-700 rounded text-brand-500 focus:ring-brand-500 focus:ring-offset-slate-950">
                    <label for="remember" class="ml-2 text-sm text-slate-400">Remember my device</label>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-gradient-to-r from-brand-600 to-emerald-500 hover:from-brand-500 hover:to-emerald-400 text-white font-bold py-3 px-4 rounded-xl shadow-[0_0_20px_rgba(34,197,94,0.3)] transition-all flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span>Authenticate</span>
                    </button>
                </div>
            </form>
            
            <div class="mt-8 pt-6 border-t border-slate-800/60 text-center">
                <p class="text-xs text-slate-500">Demo User: admin@vicoba.local / password123</p>
            </div>
        </div>
    </div>
</body>
</html>
