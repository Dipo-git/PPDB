@extends('layouts.app')

@section('content')
<div class="flex h-screen overflow-hidden bg-[#0B0F19]">

    <!-- Sidebar Backdrop for Mobile -->
    <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm hidden lg:hidden"></div>

    <!-- Sidebar Siswa -->
    <aside id="siswa-sidebar" class="fixed inset-y-0 left-0 z-50 w-72 transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:inset-0 shrink-0">
        <div class="flex flex-col h-full glass-card border-r border-white/10 bg-[#0F172A]/70 backdrop-blur-2xl">
            <!-- Brand Logo -->
            <div class="flex items-center justify-between px-6 py-5 border-b border-white/10">
                <a href="{{ route('siswa.dashboard') }}" class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-cyan-500 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-cyan-500/25">
                        <i data-lucide="user" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <div class="font-bold text-base text-white tracking-wide">PORTAL SISWA</div>
                        <div class="text-[11px] font-medium text-cyan-400">PPDB SMK 2026</div>
                    </div>
                </a>
                <button onclick="toggleSidebar()" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/10">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Nav Links -->
            <nav class="flex-1 px-4 py-4 space-y-1.5 overflow-y-auto custom-scrollbar">
                <div class="px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Alur Pendaftaran</div>

                <a href="{{ route('siswa.dashboard') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('siswa.dashboard') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="layout-grid" class="w-4 h-4 mr-3 {{ request()->routeIs('siswa.dashboard') ? 'text-indigo-400' : '' }}"></i>
                    <span>Dashboard & Status</span>
                </a>

                <a href="{{ route('siswa.pendaftaran.form') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('siswa.pendaftaran.*') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="clipboard-list" class="w-4 h-4 mr-3 {{ request()->routeIs('siswa.pendaftaran.*') ? 'text-indigo-400' : '' }}"></i>
                    <span>Formulir Pendaftaran</span>
                </a>

                <a href="{{ route('siswa.berkas.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('siswa.berkas.*') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="upload-cloud" class="w-4 h-4 mr-3 {{ request()->routeIs('siswa.berkas.*') ? 'text-indigo-400' : '' }}"></i>
                    <span>Upload Berkas</span>
                </a>

                <a href="{{ route('siswa.pembayaran.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('siswa.pembayaran.*') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="wallet-cards" class="w-4 h-4 mr-3 {{ request()->routeIs('siswa.pembayaran.*') ? 'text-indigo-400' : '' }}"></i>
                    <span>Tagihan & Pembayaran</span>
                </a>

                <a href="{{ route('siswa.seleksi.kartu') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('siswa.seleksi.*') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="calendar-check" class="w-4 h-4 mr-3 {{ request()->routeIs('siswa.seleksi.*') ? 'text-indigo-400' : '' }}"></i>
                    <span>Jadwal & Kartu Ujian</span>
                </a>

                <a href="{{ route('siswa.hasil.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('siswa.hasil.*') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="award" class="w-4 h-4 mr-3 {{ request()->routeIs('siswa.hasil.*') ? 'text-indigo-400' : '' }}"></i>
                    <span>Pengumuman Kelulusan</span>
                </a>

                <a href="{{ route('siswa.daftar-ulang.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('siswa.daftar-ulang.*') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="check-check" class="w-4 h-4 mr-3 {{ request()->routeIs('siswa.daftar-ulang.*') ? 'text-indigo-400' : '' }}"></i>
                    <span>Daftar Ulang</span>
                </a>
            </nav>

            <!-- User Footer in Sidebar -->
            <div class="p-4 border-t border-white/10 bg-black/20">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3 overflow-hidden">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-cyan-500 to-indigo-600 flex items-center justify-center font-bold text-white shrink-0 shadow-md">
                            {{ substr(auth()->user()->name ?? 'S', 0, 1) }}
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-sm font-semibold text-white truncate">{{ auth()->user()->name ?? 'Calon Siswa' }}</div>
                            <div class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" title="Logout" class="p-2 rounded-lg text-rose-400 hover:text-white hover:bg-rose-500/20 transition-all">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        <!-- Topbar Header -->
        <header class="glass-card border-b border-white/10 bg-[#0F172A]/40 backdrop-blur-md px-6 py-3.5 flex items-center justify-between z-30">
            <div class="flex items-center space-x-4">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="text-sm font-medium text-slate-300">
                    @yield('header_title', 'Portal Calon Siswa')
                </div>
            </div>

            <div class="flex items-center space-x-3">
                <div class="text-xs text-slate-400">
                    No. Pendaftaran: 
                    <span class="text-indigo-400 font-mono font-semibold">
                        {{ auth()->user()->pendaftaran?->no_pendaftaran ?? 'Belum Generate' }}
                    </span>
                </div>
            </div>
        </header>

        <!-- Page Body Area -->
        <main class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6 custom-scrollbar">
            @yield('siswa_content')
        </main>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('siswa-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }
</script>
@endsection
