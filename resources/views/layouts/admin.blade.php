@extends('layouts.app')

@section('content')
<div class="flex h-screen overflow-hidden bg-[#FAF8FF]">

    <!-- Sidebar Backdrop for Mobile -->
    <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-xs hidden lg:hidden"></div>

    <!-- Sidebar Admin (Sesuai Frame Figma Dashboard Administrator 104:9278) -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:inset-0 shrink-0">
        <div class="flex flex-col h-full bg-white/80 backdrop-blur-xl border-r border-indigo-100/80 shadow-xs">
            
            <!-- Brand Logo -->
            <div class="flex items-center justify-between px-6 py-5 border-b border-indigo-50">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-600 flex items-center justify-center text-white shadow-md shadow-indigo-500/25">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <div class="font-bold text-sm text-slate-900 tracking-tight">PPDB Online</div>
                        <div class="text-[11px] font-medium text-indigo-600">Portal Administrator</div>
                    </div>
                </a>
                <button onclick="toggleSidebar()" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Nav Links (Sesuai Desain Figma Portal Admin) -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto custom-scrollbar">
                
                <!-- 1. Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/60' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Dashboard</span>
                </a>

                <!-- 2. Data Master Jurusan -->
                <a href="{{ route('admin.jurusan.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.jurusan.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/60' }}">
                    <i data-lucide="layers" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.jurusan.*') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Master Jurusan</span>
                </a>

                <!-- 3. Calon Peserta -->
                <a href="{{ route('admin.siswa.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.siswa.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/60' }}">
                    <i data-lucide="users" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.siswa.*') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Calon Peserta</span>
                </a>

                <!-- 4. Verifikasi Berkas -->
                <a href="{{ route('admin.verifikasi.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.verifikasi.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/60' }}">
                    <i data-lucide="folder-check" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.verifikasi.*') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Berkas Dokumen</span>
                </a>

                <!-- 5. Pembayaran -->
                <a href="{{ route('admin.pembayaran.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.pembayaran.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/60' }}">
                    <i data-lucide="credit-card" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.pembayaran.*') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Pembayaran</span>
                </a>

                <!-- 6. Seleksi & Jadwal -->
                <a href="{{ route('admin.seleksi.jadwal') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.seleksi.jadwal') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/60' }}">
                    <i data-lucide="calendar" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.seleksi.jadwal') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Jadwal Seleksi</span>
                </a>

                <!-- 7. Input Nilai -->
                <a href="{{ route('admin.seleksi.nilai') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.seleksi.nilai') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/60' }}">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.seleksi.nilai') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Input Nilai Tes</span>
                </a>

                <!-- 8. Hasil Seleksi -->
                <a href="{{ route('admin.seleksi.hasil') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.seleksi.hasil') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/60' }}">
                    <i data-lucide="award" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.seleksi.hasil') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Hasil Seleksi</span>
                </a>

                <!-- 9. Laporan -->
                <a href="{{ route('admin.laporan.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all {{ request()->routeIs('admin.laporan.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/60' }}">
                    <i data-lucide="printer" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.laporan.*') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Laporan & Cetak</span>
                </a>
            </nav>

            <!-- Sidebar Footer (Sesuai Frame Figma) -->
            <div class="p-4 border-t border-indigo-50 bg-slate-50/60">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                        <span class="text-[11px] font-semibold text-slate-600">Sistem PPDB Aktif</span>
                    </div>
                    <span class="text-[10px] font-mono font-bold text-slate-400 bg-slate-200/60 px-2 py-0.5 rounded-md">v2.6</span>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        
        <!-- Topbar Header -->
        <header class="bg-white/70 backdrop-blur-md border-b border-indigo-100/70 px-6 py-3.5 flex items-center justify-between z-30 shrink-0">
            <div class="flex items-center space-x-4">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="text-sm font-bold text-slate-900 tracking-tight">
                    @yield('header_title', 'Portal Administrator PPDB')
                </div>
            </div>

            <!-- User Info & Logout -->
            <div class="flex items-center space-x-4">
                <div class="hidden sm:flex flex-col text-right">
                    <span class="text-xs font-bold text-slate-900">{{ auth()->user()->name ?? 'Administrator' }}</span>
                    <span class="text-[11px] font-semibold text-indigo-600">Panitia PPDB</span>
                </div>

                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-600 flex items-center justify-center font-bold text-white shadow-sm text-xs">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" title="Keluar / Logout" class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-all">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </header>

        <!-- Page Dynamic Body Container -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 custom-scrollbar">
            <div class="max-w-7xl mx-auto space-y-6">
                @yield('admin_content')
            </div>
        </main>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (sidebar.classList.contains('-translate-x-full')) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        }
    }
</script>
@endsection
