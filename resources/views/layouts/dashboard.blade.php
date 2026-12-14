@extends('layouts.app')

@section('content')
@php
    $user = auth()->user();
    $namaTampil = $user->namaTampil();
    $parts = preg_split('/\s+/', trim((string) $namaTampil)) ?: [];
    $inisial = strtoupper(substr($parts[0] ?? 'U', 0, 1) . substr($parts[1] ?? '', 0, 1));
@endphp

<div class="min-h-screen bg-white flex">
    <div id="sidebar-backdrop" class="fixed inset-0 z-30 bg-slate-950/40 backdrop-blur-[1px] hidden lg:hidden" onclick="window.tutupSidebarMobile()"></div>

    <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 min-w-[16rem] shrink-0 bg-[#ECEFF4] border-r border-slate-200/80 text-slate-800 flex flex-col transition-transform -translate-x-full lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
        <div class="flex items-center justify-between px-5 h-16 border-b border-slate-200/80">
            <a href="{{ route('guest.index') }}" class="flex items-center gap-2.5">
                <x-logo-ukm ukuran="sm" />
                <div class="leading-none">
                    <span class="font-display font-bold text-base tracking-tight text-[#132238]">SI-UKM</span>
                    <span class="block text-[10px] font-medium text-slate-500 mt-0.5">UPI Bandung</span>
                </div>
            </a>
            <button type="button" title="Sembunyikan sidebar" onclick="window.sembunyikanSidebar()" class="w-7 h-7 rounded-full border border-slate-200 bg-white text-slate-500 hover:text-[#132238] flex items-center justify-center text-xs transition-colors">
                ✕
            </button>
        </div>

        <div class="p-3.5 pb-2">
            <div class="rounded-2xl bg-white border border-slate-200/80 p-3.5 shadow-xs flex items-center gap-3">
                <div class="h-9 w-9 shrink-0 rounded-full bg-[#132238] text-white font-display font-bold text-xs flex items-center justify-center">
                    {{ $inisial }}
                </div>
                <div class="min-w-0 flex-1">
                    <div class="font-bold text-xs sm:text-sm text-slate-900 truncate">{{ $namaTampil }}</div>
                    <div class="mt-1 flex items-center gap-1.5">
                        <x-label-status :nilai="$user->role" />
                        <span class="text-[11px] text-slate-500 truncate">{{ '@' . $user->username }}</span>
                    </div>
                </div>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-3.5 py-3 space-y-5">
            @yield('sidebar-menu')
        </nav>

        <div class="p-3.5 border-t border-slate-200/80 space-y-2">
            <a href="{{ route('guest.index') }}" class="block rounded-full bg-white border border-slate-200/80 py-2 text-center text-xs font-semibold text-[#132238] hover:bg-slate-50 transition-colors">
                Beranda Publik
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full rounded-full bg-rose-50 border border-rose-200 hover:bg-rose-600 hover:text-white hover:border-rose-600 py-2 text-xs font-semibold text-rose-700 transition-colors">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-slate-100 px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="window.bukaSidebarMobile()" class="lg:hidden rounded-full bg-[#F1F3F6] border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700">☰</button>
                <button type="button" id="btn-buka-desktop-sidebar" onclick="window.bukaSidebarDesktop()" class="hidden items-center gap-1.5 rounded-full bg-[#F1F3F6] border border-slate-200/80 px-3.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-[#ECEFF4] transition-colors">
                    ☰ Buka Menu
                </button>
                <div class="min-w-0">
                    <h1 class="font-display text-base sm:text-lg font-bold text-[#132238] truncate">@yield('page-title', 'Dashboard')</h1>
                    @hasSection('page-subtitle')
                        <p class="text-[11px] text-slate-500 truncate">@yield('page-subtitle')</p>
                    @endif
                </div>
            </div>
            <x-tombol-tema />
        </header>

        <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto space-y-5">
            @if (session('success'))
                <div class="rounded-2xl border bg-emerald-50 border-emerald-200 p-3.5 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="rounded-2xl border bg-rose-50 border-rose-200 p-3.5 text-sm text-rose-700">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="rounded-2xl border bg-rose-50 border-rose-200 p-3.5 text-sm text-rose-700">
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('dashboard-content')
        </main>

        <x-footer :ringkas="true" />
    </div>
</div>

<script>
    window.bukaSidebarMobile = function () {
        document.getElementById('app-sidebar').classList.remove('-translate-x-full');
        document.getElementById('sidebar-backdrop').classList.remove('hidden');
    };
    window.tutupSidebarMobile = function () {
        document.getElementById('app-sidebar').classList.add('-translate-x-full');
        document.getElementById('sidebar-backdrop').classList.add('hidden');
    };
    window.bukaSidebarDesktop = function () {
        const aside = document.getElementById('app-sidebar');
        const btn = document.getElementById('btn-buka-desktop-sidebar');
        aside.classList.remove('lg:hidden');
        btn.classList.add('hidden');
        btn.classList.remove('lg:inline-flex');
    };
    window.sembunyikanSidebar = function () {
        window.tutupSidebarMobile();
        if (window.innerWidth >= 1024) {
            const aside = document.getElementById('app-sidebar');
            const btn = document.getElementById('btn-buka-desktop-sidebar');
            aside.classList.add('lg:hidden');
            btn.classList.remove('hidden');
            btn.classList.add('lg:inline-flex');
        }
    };
</script>
@endsection
