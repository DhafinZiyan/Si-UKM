@php
    $navBase = 'flex items-center gap-2.5 rounded-xl px-3 py-2 text-[13px] font-semibold transition-all';
    $navActive = 'bg-[#132238] text-white shadow-xs';
    $navIdle = 'text-slate-600 hover:bg-white hover:text-[#132238]';
@endphp

<div>
    <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">
        Manajemen Master Data
    </div>
    <div class="space-y-1">
        <a href="{{ route('admin.users') }}" class="{{ $navBase }} {{ request()->routeIs('admin.users') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
            <span class="truncate">Data User</span>
        </a>
        <a href="{{ route('admin.ukm') }}" class="{{ $navBase }} {{ request()->routeIs('admin.ukm') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z" />
                <path d="m12 12 8-4.5M12 12v9M12 12 4 7.5" />
            </svg>
            <span class="truncate">Data UKM &amp; Pembimbing</span>
        </a>
        <a href="{{ route('admin.lomba') }}" class="{{ $navBase }} {{ request()->routeIs('admin.lomba') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6" />
                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18" />
                <path d="M4 22h16" />
                <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z" />
            </svg>
            <span class="truncate">Info Lomba &amp; Tag UKM</span>
        </a>
    </div>
</div>

<div>
    <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">
        Akun
    </div>
    <div class="space-y-1">
        <a href="{{ route('admin.profil') }}" class="{{ $navBase }} {{ request()->routeIs('admin.profil') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="8" r="4" />
                <path d="M20 21a8 8 0 1 0-16 0" />
            </svg>
            <span class="truncate">Profil Saya</span>
        </a>
    </div>
</div>
