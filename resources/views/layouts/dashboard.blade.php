@extends('layouts.app')

@section('content')
@php
    $user = auth()->user();
    $namaTampil = $user->namaTampil();
@endphp

<div class="min-h-screen bg-slate-50 flex">
    <div id="sidebar-backdrop" class="fixed inset-0 z-30 bg-slate-900/50 hidden lg:hidden" onclick="window.tutupSidebarMobile()"></div>

    <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-100 flex flex-col transition-transform -translate-x-full lg:static lg:translate-x-0">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-800">
            <a href="{{ route('guest.index') }}" class="flex items-center gap-2.5">
                <x-logo-ukm ukuran="sm" />
                <span class="font-bold text-sm">SI-UKM</span>
            </a>
            <button type="button" title="Sembunyikan sidebar" onclick="window.sembunyikanSidebar()" class="text-slate-400 hover:text-white text-sm">✕</button>
        </div>

        <div class="px-5 py-3.5 border-b border-slate-800 bg-slate-800/40">
            <div class="font-semibold text-sm truncate">{{ $namaTampil }}</div>
            <div class="mt-1 flex items-center gap-2">
                <x-label-status :nilai="$user->role" />
                <span class="text-xs text-slate-400 truncate">{{ '@' . $user->username }}</span>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-4">
            @yield('sidebar-menu')
        </nav>

        <div class="p-4 border-t border-slate-800 space-y-2">
            <a href="{{ route('guest.index') }}" class="block rounded-lg border border-slate-700 py-2 text-center text-xs text-slate-300 hover:bg-slate-800">
                Beranda Publik
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full rounded-lg bg-rose-600 hover:bg-rose-700 py-2 text-xs font-semibold text-white">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-20 bg-white border-b border-slate-200 px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="window.bukaSidebarMobile()" class="lg:hidden rounded-lg border border-slate-300 px-2.5 py-1 text-sm">☰</button>
                <button type="button" id="btn-toggle-desktop-sidebar" onclick="window.toggleSidebarDesktop()" class="hidden lg:inline-flex items-center gap-1.5 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                    ☰ Tutup Menu
                </button>
                <div class="min-w-0">
                    <h1 class="text-lg font-bold text-slate-900 truncate">@yield('page-title', 'Dashboard')</h1>
                    @hasSection('page-subtitle')
                        <p class="text-xs text-slate-500 truncate">@yield('page-subtitle')</p>
                    @endif
                </div>
            </div>
            <x-tombol-tema />
        </header>

        <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto space-y-5">
            @if (session('success'))
                <div class="rounded-xl border bg-emerald-50 border-emerald-200 p-3.5 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="rounded-xl border bg-rose-50 border-rose-200 p-3.5 text-sm text-rose-700">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="rounded-xl border bg-rose-50 border-rose-200 p-3.5 text-sm text-rose-700">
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
    window.toggleSidebarDesktop = function () {
        const aside = document.getElementById('app-sidebar');
        const btn = document.getElementById('btn-toggle-desktop-sidebar');
        const hidden = aside.classList.toggle('lg:hidden');
        btn.textContent = hidden ? '☰ Buka Menu' : '☰ Tutup Menu';
    };
    window.sembunyikanSidebar = function () {
        window.tutupSidebarMobile();
        if (window.innerWidth >= 1024) {
            const aside = document.getElementById('app-sidebar');
            const btn = document.getElementById('btn-toggle-desktop-sidebar');
            aside.classList.add('lg:hidden');
            btn.textContent = '☰ Buka Menu';
        }
    };
</script>
@endsection
