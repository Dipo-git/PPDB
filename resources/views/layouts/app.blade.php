<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem PPDB Online') | SMK Unggulan</title>
    
    <!-- Google Fonts: Plus Jakarta Sans (Sesuai Desain Figma) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Tailwind & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="bg-[#FAF8FF] text-slate-800 font-sans min-h-screen antialiased selection:bg-indigo-600 selection:text-white relative overflow-x-hidden">
    <!-- Atmospheric Ambient Glows (Sesuai Desain Figma PPDB) -->
    <div class="fixed -top-40 -left-40 w-[600px] h-[600px] rounded-full bg-indigo-400/10 blur-[130px] pointer-events-none -z-10"></div>
    <div class="fixed top-1/3 -right-40 w-[550px] h-[550px] rounded-full bg-purple-400/10 blur-[140px] pointer-events-none -z-10"></div>
    <div class="fixed -bottom-40 left-1/3 w-[650px] h-[650px] rounded-full bg-blue-400/10 blur-[150px] pointer-events-none -z-10"></div>

    <!-- Flash Messages -->
    <div class="fixed top-5 right-5 z-50 max-w-md w-full space-y-3 pointer-events-none">
        @if(session('success'))
            <div class="glass-card bg-emerald-50/95 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl shadow-xl flex items-center space-x-3 pointer-events-auto transition-all animate-bounce-short">
                <div class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-sm">
                    <i data-lucide="check" class="w-4 h-4"></i>
                </div>
                <div class="text-sm font-semibold">{{ session('success') }}</div>
            </div>
        @endif
        @if(session('error'))
            <div class="glass-card bg-rose-50/95 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl shadow-xl flex items-center space-x-3 pointer-events-auto">
                <div class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0 shadow-sm">
                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                </div>
                <div class="text-sm font-semibold">{{ session('error') }}</div>
            </div>
        @endif
        @if($errors->any())
            <div class="glass-card bg-rose-50/95 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-2xl shadow-xl pointer-events-auto">
                <div class="flex items-center space-x-2 font-bold text-rose-700 text-sm mb-1.5">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    <span>Terdapat Kesalahan Pengisian:</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-1 text-rose-700/90 font-medium">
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
