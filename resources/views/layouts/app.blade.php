<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem PPDB Online') | PPDB SMK Unggulan</title>
    
    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Tailwind & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="bg-[#0B0F19] text-slate-100 font-sans min-h-screen antialiased selection:bg-indigo-600 selection:text-white relative overflow-x-hidden">
    <!-- Ambient Glow Orbs -->
    <div class="fixed top-[-10%] left-[-10%] w-[500px] h-[500px] rounded-full bg-indigo-600/15 blur-[120px] pointer-events-none -z-10"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[600px] h-[600px] rounded-full bg-cyan-600/10 blur-[140px] pointer-events-none -z-10"></div>
    <div class="fixed top-[40%] right-[20%] w-[400px] h-[400px] rounded-full bg-purple-600/10 blur-[130px] pointer-events-none -z-10"></div>

    <!-- Flash Messages -->
    <div class="fixed top-5 right-5 z-50 max-w-md w-full space-y-3 pointer-events-none">
        @if(session('success'))
            <div class="glass-card bg-emerald-950/80 border-emerald-500/40 text-emerald-200 px-4 py-3 rounded-xl shadow-xl flex items-center space-x-3 pointer-events-auto">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-400 shrink-0"></i>
                <div class="text-sm font-medium">{{ session('success') }}</div>
            </div>
        @endif
        @if(session('error'))
            <div class="glass-card bg-rose-950/80 border-rose-500/40 text-rose-200 px-4 py-3 rounded-xl shadow-xl flex items-center space-x-3 pointer-events-auto">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-400 shrink-0"></i>
                <div class="text-sm font-medium">{{ session('error') }}</div>
            </div>
        @endif
        @if($errors->any())
            <div class="glass-card bg-rose-950/80 border-rose-500/40 text-rose-200 px-4 py-3 rounded-xl shadow-xl pointer-events-auto">
                <div class="flex items-center space-x-2 font-semibold text-rose-300 text-sm mb-1">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    <span>Terdapat Kesalahan:</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-200/90">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    @yield('content')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
