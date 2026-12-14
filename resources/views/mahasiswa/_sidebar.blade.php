@php
    $ukmPengurusSidebar = auth()->user()->mahasiswa->ukmPengurus();
    $navBase = 'flex items-center gap-2.5 rounded-xl px-3 py-2 text-[13px] font-semibold transition-all';
    $navActive = 'bg-[#132238] text-white shadow-xs';
    $navIdle = 'text-slate-600 hover:bg-white hover:text-[#132238]';
@endphp

<div>
    <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">
        Menu Mahasiswa
    </div>
    <div class="space-y-1">
        <a href="{{ route('mahasiswa.dashboard') }}" class="{{ $navBase }} {{ request()->routeIs('mahasiswa.dashboard') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="9" rx="1.5" />
                <rect x="14" y="3" width="7" height="5" rx="1.5" />
                <rect x="14" y="12" width="7" height="9" rx="1.5" />
                <rect x="3" y="16" width="7" height="5" rx="1.5" />
            </svg>
            <span class="truncate">Dashboard &amp; Poin SKPI</span>
        </a>
        <a href="{{ route('mahasiswa.ukm') }}" class="{{ $navBase }} {{ request()->routeIs('mahasiswa.ukm') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z" />
                <path d="m12 12 8-4.5M12 12v9M12 12 4 7.5" />
            </svg>
            <span class="truncate">Daftar UKM</span>
        </a>
        <a href="{{ route('mahasiswa.partisipasi') }}" class="{{ $navBase }} {{ request()->routeIs('mahasiswa.partisipasi') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 20h9" />
                <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4Z" />
            </svg>
            <span class="truncate">Klaim Partisipasi SKPI</span>
        </a>
    </div>
</div>

<div>
    <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">
        Akun
    </div>
    <div class="space-y-1">
        <a href="{{ route('mahasiswa.profil') }}" class="{{ $navBase }} {{ request()->routeIs('mahasiswa.profil') ? $navActive : $navIdle }}">
            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="8" r="4" />
                <path d="M20 21a8 8 0 1 0-16 0" />
            </svg>
            <span class="truncate">Profil Saya</span>
        </a>
    </div>
</div>

@if ($ukmPengurusSidebar->isNotEmpty())
    <div>
        <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">
            Pengurus UKM ({{ $ukmPengurusSidebar->count() }})
        </div>
        <div class="space-y-1">
            <a href="{{ route('mahasiswa.pengurus.keanggotaan') }}" class="{{ $navBase }} {{ request()->routeIs('mahasiswa.pengurus.keanggotaan') ? $navActive : $navIdle }}">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                <span class="truncate">Anggota &amp; Struktur UKM</span>
            </a>
            <a href="{{ route('mahasiswa.pengurus.kegiatan') }}" class="{{ $navBase }} {{ request()->routeIs('mahasiswa.pengurus.kegiatan') ? $navActive : $navIdle }}">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" />
                    <path d="M16 2v4M8 2v4M3 10h18" />
                </svg>
                <span class="truncate">Kelola Kegiatan UKM</span>
            </a>
            <a href="{{ route('mahasiswa.pengurus.verifikasi') }}" class="{{ $navBase }} {{ request()->routeIs('mahasiswa.pengurus.verifikasi') ? $navActive : $navIdle }}">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    <path d="m9 12 2 2 4-4" />
                </svg>
                <span class="truncate">Verifikasi SKPI (Tahap 1)</span>
            </a>
        </div>
    </div>
@endif
