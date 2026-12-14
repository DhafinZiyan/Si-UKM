@php
    $navBase = 'flex items-center gap-2.5 rounded-xl px-3 py-2 text-[13px] font-semibold transition-all';
    $navActive = 'bg-[#132238] text-white shadow-xs';
    $navIdle = 'text-slate-600 hover:bg-white hover:text-[#132238]';
@endphp

<div>
    <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">
        Dosen Pembimbing
    </div>
    <div class="space-y-1">
        <a href="{{ route('dosen.ukm') }}" class="{{ $navBase }} {{ request()->routeIs('dosen.ukm') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z" />
                <path d="m12 12 8-4.5M12 12v9M12 12 4 7.5" />
            </svg>
            <span class="truncate">UKM Bimbingan &amp; Anggota</span>
        </a>
        <a href="{{ route('dosen.validasi') }}" class="{{ $navBase }} {{ request()->routeIs('dosen.validasi') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                <path d="m9 11 3 3L22 4" />
            </svg>
            <span class="truncate">Validasi Akhir SKPI</span>
        </a>
    </div>
</div>

<div>
    <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">
        Akun
    </div>
    <div class="space-y-1">
        <a href="{{ route('dosen.profil') }}" class="{{ $navBase }} {{ request()->routeIs('dosen.profil') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="8" r="4" />
                <path d="M20 21a8 8 0 1 0-16 0" />
            </svg>
            <span class="truncate">Profil Saya</span>
        </a>
    </div>
</div>
