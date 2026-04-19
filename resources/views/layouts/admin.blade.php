<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'GymPro' }} | Member Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-slate-900 text-white fixed h-full transition-all duration-300 z-10">
            <div class="p-6">
                <h1 class="text-2xl font-bold bg-gradient-to-r from-violet-400 to-indigo-400 bg-clip-text text-transparent">
                    GymPro.
                </h1>
            </div>
            
            <nav class="mt-6 px-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-violet-600 shadow-lg shadow-violet-900/20' : 'hover:bg-slate-800' }}">
                    <span class="mr-3 text-lg opacity-80">📊</span>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="{{ route('admin.members.index') }}" class="flex items-center p-3 rounded-xl transition-all {{ request()->routeIs('admin.members.*') ? 'bg-violet-600 shadow-lg shadow-violet-900/20' : 'hover:bg-slate-800' }}">
                    <span class="mr-3 text-lg opacity-80">👥</span>
                    <span class="font-medium">Members</span>
                </a>
                <a href="{{ route('admin.plans.index') }}" class="flex items-center p-3 rounded-xl transition-all {{ request()->routeIs('admin.plans.*') ? 'bg-violet-600 shadow-lg shadow-violet-900/20' : 'hover:bg-slate-800' }}">
                    <span class="mr-3 text-lg opacity-80">📋</span>
                    <span class="font-medium">Plans</span>
                </a>
                <a href="{{ route('admin.payments.index') }}" class="flex items-center p-3 rounded-xl transition-all {{ request()->routeIs('admin.payments.*') ? 'bg-violet-600 shadow-lg shadow-violet-900/20' : 'hover:bg-slate-800' }}">
                    <span class="mr-3 text-lg opacity-80">💰</span>
                    <span class="font-medium">Fees/Payments</span>
                </a>
                <a href="{{ route('admin.expenses.index') }}" class="flex items-center p-3 rounded-xl transition-all {{ request()->routeIs('admin.expenses.*') ? 'bg-violet-600 shadow-lg shadow-violet-900/20' : 'hover:bg-slate-800' }}">
                    <span class="mr-3 text-lg opacity-80">💸</span>
                    <span class="font-medium">Expenses</span>
                </a>
            </nav>

            <div class="absolute bottom-8 left-0 w-full px-4">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center w-full p-3 rounded-xl hover:bg-red-500/10 hover:text-red-400 transition-all text-slate-400">
                        <span class="mr-3 text-lg opacity-80">🚪</span>
                        <span class="font-medium">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64 p-8">
            <header class="flex justify-between items-center mb-10">
                <div>
                    <h2 class="text-3xl font-bold text-slate-900">@yield('title', 'Welcome Back')</h2>
                    <p class="text-slate-500 mt-1">Gym Member Management simplified.</p>
                </div>
                
                @yield('actions')
            </header>

            @if(session('success'))
            <div class="mb-6 animate-fade-in p-4 bg-emerald-100 border border-emerald-200 text-emerald-800 rounded-xl flex items-center shadow-sm">
                <span class="mr-3">✅</span>
                {{ session('success') }}
            </div>
            @endif

            <div class="animate-content-up">
                @yield('content')
            </div>
        </main>
    </div>

    <style>
        .animate-fade-in { animation: fadeIn 0.5s ease-out; }
        .animate-content-up { animation: contentUp 0.6s cubic-bezier(0, 0, 0.2, 1); }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes contentUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</body>
</html>
