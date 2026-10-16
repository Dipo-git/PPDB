@extends('layouts.app')

@section('content')
<div class="flex h-screen overflow-hidden bg-[#0B0F19]">

    <!-- Sidebar Backdrop for Mobile -->
    <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm hidden lg:hidden"></div>

    <!-- Sidebar Admin -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-72 transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:inset-0 shrink-0">
        <div class="flex flex-col h-full glass-card border-r border-white/10 bg-[#0F172A]/70 backdrop-blur-2xl">
            <!-- Brand Logo -->
            <div class="flex items-center justify-between px-6 py-5 border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-cyan-500 flex items-center justify-center text-white shadow-lg shadow-indigo-500/25">
                        <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <div class="font-bold text-base text-white tracking-wide">PPDB ONLINE</div>
                        <div class="text-[11px] font-medium text-cyan-400">Portal Administrator</div>
                    </div>
                </a>
                <button onclick="toggleSidebar()" class="lg:hidden p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/10">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Nav Links -->
            <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto custom-scrollbar">
                <div class="px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Menu Utama</div>

                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.dashboard') ? 'text-indigo-400' : '' }}"></i>
                    <span>Dashboard</span>
                </a>

                <div class="pt-4 px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Data Master</div>

                <a href="{{ route('admin.jurusan.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.jurusan.*') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="layers" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.jurusan.*') ? 'text-indigo-400' : '' }}"></i>
                    <span>Data Jurusan</span>
                </a>

                <a href="{{ route('admin.siswa.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.siswa.*') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="users" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.siswa.*') ? 'text-indigo-400' : '' }}"></i>
                    <span>Calon Peserta</span>
                </a>

                <div class="pt-4 px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Verifikasi & Transaksi</div>

                <a href="{{ route('admin.verifikasi.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.verifikasi.*') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="file-check-2" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.verifikasi.*') ? 'text-indigo-400' : '' }}"></i>
                    <span>Verifikasi Berkas</span>
                </a>

                <a href="{{ route('admin.pembayaran.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.pembayaran.*') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="credit-card" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.pembayaran.*') ? 'text-indigo-400' : '' }}"></i>
                    <span>Pembayaran</span>
                </a>

                <div class="pt-4 px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Seleksi & Hasil</div>

                <a href="{{ route('admin.seleksi.jadwal') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.seleksi.jadwal') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="calendar" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.seleksi.jadwal') ? 'text-indigo-400' : '' }}"></i>
                    <span>Jadwal Ujian</span>
                </a>

                <a href="{{ route('admin.seleksi.nilai') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.seleksi.nilai') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="edit-3" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.seleksi.nilai') ? 'text-indigo-400' : '' }}"></i>
                    <span>Input Nilai Tes</span>
                </a>

                <a href="{{ route('admin.seleksi.hasil') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.seleksi.hasil') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="award" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.seleksi.hasil') ? 'text-indigo-400' : '' }}"></i>
                    <span>Hasil Seleksi</span>
                </a>

                <a href="{{ route('admin.daftar-ulang.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.daftar-ulang.*') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="user-check" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.daftar-ulang.*') ? 'text-indigo-400' : '' }}"></i>
                    <span>Daftar Ulang</span>
                </a>

                <div class="pt-4 px-3 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Laporan</div>

                <a href="{{ route('admin.laporan.index') }}" class="flex items-center px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs('admin.laporan.*') ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                    <i data-lucide="printer" class="w-4 h-4 mr-3 {{ request()->routeIs('admin.laporan.*') ? 'text-indigo-400' : '' }}"></i>
                    <span>Cetak Laporan</span>
                </a>
            </nav>

            <!-- User Footer in Sidebar -->
            <div class="p-4 border-t border-white/10 bg-black/20">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3 overflow-hidden">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-purple-500 to-indigo-600 flex items-center justify-center font-bold text-white shrink-0 shadow-md">
                            {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-sm font-semibold text-white truncate">{{ auth()->user()->name ?? 'Admin' }}</div>
                            <div class="text-xs text-slate-400 truncate">{{ auth()->user()->email ?? 'admin@ppdb.test' }}</div>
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
                <div class="text-sm font-medium text-slate-400">
                    @yield('header_title', 'Dashboard')
                </div>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('landing') }}" target="_blank" class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium text-slate-300 hover:text-white hover:bg-white/10 border border-white/10 gap-1.5">
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                    <span>Lihat Web Utama</span>
                </a>
                <div class="h-6 w-px bg-white/10"></div>
                <div class="text-xs text-slate-400 hidden md:block">
                    Tahun Ajaran: <span class="text-cyan-400 font-semibold">2026 / 2027</span>
                </div>
            </div>
        </header>

        <!-- Page Body Area -->
        <main class="flex-1 overflow-y-auto p-6 md:p-8 space-y-6 custom-scrollbar">
            @yield('admin_content')
        </main>
    </div>
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('admin-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        sidebar.classList.toggle('-translate-x-full');
        backdrop.classList.toggle('hidden');
    }
</script>
@endsection
