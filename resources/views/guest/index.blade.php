@extends('layouts.app')

@section('title', 'SI-UKM UPI | Sistem Informasi Unit Kegiatan Mahasiswa')

@php
    $resolveUkmImage = function (?string $kategori, ?string $namaUkm = '') {
        $kat = strtolower((string) $kategori);
        $nama = strtolower((string) $namaUkm);

        if (str_contains($nama, 'leppim')) {
            return asset('images/ukm-leppim.jpg');
        }
        if (str_contains($nama, 'uksk')) {
            return asset('images/ukm-uksk.jpg');
        }
        if (str_contains($nama, 'bulu tangkis')) {
            return asset('images/ukm-badminton.jpg');
        }
        if (str_contains($nama, 'sepakbola') || str_contains($nama, 'futsal')) {
            return asset('images/ukm-futsal.jpg');
        }
        if (str_contains($nama, 'basket')) {
            return asset('images/ukm-basket.jpg');
        }
        if (str_contains($nama, 'psm') || str_contains($nama, 'paduan suara')) {
            return asset('images/ukm-psm.jpg');
        }
        if (str_contains($nama, 'kabumi')) {
            return asset('images/ukm-kabumi.jpg');
        }
        if (str_contains($nama, 'kopma') || str_contains($kat, 'kewirausahaan')) {
            return asset('images/ukm-kopma.jpg');
        }
        if (str_contains($nama, 'ukdm')) {
            return asset('images/ukm-ukdm.jpg');
        }
        if (str_contains($nama, 'pmk')) {
            return asset('images/ukm-pmk.jpg');
        }
        if (str_contains($nama, 'mahacita') || str_contains($kat, 'pecinta alam')) {
            return asset('images/ukm-mahacita.jpg');
        }
        if (str_contains($nama, 'upm') || str_contains($kat, 'media') || str_contains($kat, 'jurnalistik')) {
            return asset('images/ukm-upm.jpg');
        }

        if (str_contains($kat, 'olahraga')) {
            return asset('images/ukm-futsal.jpg');
        }
        if (str_contains($kat, 'seni') || str_contains($kat, 'budaya')) {
            return asset('images/ukm-kabumi.jpg');
        }
        if (str_contains($kat, 'keilmiahan')) {
            return asset('images/ukm-leppim.jpg');
        }
        if (str_contains($kat, 'kerohanian')) {
            return asset('images/ukm-ukdm.jpg');
        }

        return asset('images/ukm-uksk.jpg');
    };

    $searchCatalog = collect();
    foreach ($ukmList as $u) {
        $searchCatalog->push([
            'type' => 'ukm',
            'id' => $u->id_ukm,
            'title' => $u->nama_ukm,
            'subtitle' => 'UKM • ' . $u->kategori,
            'image' => $resolveUkmImage($u->kategori, $u->nama_ukm),
            'search' => strtolower($u->nama_ukm . ' ' . $u->kategori . ' ' . $u->deskripsi . ' ' . $u->dosen->nama),
        ]);
    }
    foreach ($kegiatanList as $kg) {
        $searchCatalog->push([
            'type' => 'kegiatan',
            'id' => $kg->id_kegiatan,
            'title' => $kg->nama_kegiatan,
            'subtitle' => 'Agenda • ' . $kg->ukm->nama_ukm . ' (' . $kg->tanggal . ')',
            'image' => $resolveUkmImage($kg->ukm->kategori ?? '', $kg->ukm->nama_ukm ?? ''),
            'search' => strtolower($kg->nama_kegiatan . ' ' . $kg->lokasi . ' ' . $kg->deskripsi . ' ' . $kg->ukm->nama_ukm . ' ' . $kg->tanggal),
        ]);
    }
    foreach ($lombaList as $lb) {
        $firstUkm = $lb->ukms->first();
        $ukmNames = $lb->ukms->pluck('nama_ukm')->implode(' ');
        $searchCatalog->push([
            'type' => 'lomba',
            'id' => $lb->id_lomba,
            'title' => $lb->nama_lomba,
            'subtitle' => 'Lomba • Tenggat ' . $lb->tenggat_daftar,
            'image' => $firstUkm ? $resolveUkmImage($firstUkm->kategori, $firstUkm->nama_ukm) : asset('images/ukm-leppim.jpg'),
            'search' => strtolower($lb->nama_lomba . ' ' . $lb->penyelenggara . ' ' . $lb->tenggat_daftar . ' ' . $ukmNames),
        ]);
    }
@endphp

@section('content')
<div id="beranda" class="min-h-screen bg-white text-slate-900">
    {{-- Backdrop for Search Dropdown --}}
    <div
        id="search-backdrop"
        onclick="window.tutupDropdownPencarian()"
        class="hidden fixed inset-0 z-20 bg-slate-950/30 backdrop-blur-[1px] transition-opacity"
    ></div>

    {{-- Top Navbar --}}
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            {{-- Brand --}}
            <a href="{{ route('guest.index') }}" class="flex items-center gap-2.5 shrink-0">
                <x-logo-ukm ukuran="sm" />
                <div class="leading-none">
                    <span class="font-display font-bold text-lg tracking-tight text-[#132238]">SI-UKM</span>
                    <span class="hidden xl:block text-[10px] font-medium text-slate-500 mt-0.5">Universitas Pendidikan Indonesia</span>
                </div>
            </a>

            {{-- Center Nav Links --}}
            <nav class="hidden lg:flex items-center gap-6 text-[13px] font-medium text-slate-600">
                <a href="#beranda" class="hover:text-[#132238] transition-colors whitespace-nowrap">Beranda</a>
                <a href="#daftar-ukm" class="hover:text-[#132238] transition-colors whitespace-nowrap">Profil UKM</a>
                <a href="#jadwal-kegiatan" class="hover:text-[#132238] transition-colors whitespace-nowrap">Agenda</a>
                <a href="#info-lomba" class="hover:text-[#132238] transition-colors whitespace-nowrap">Info Lomba</a>
                <a href="#alur-skpi" class="hover:text-[#132238] transition-colors whitespace-nowrap">Alur SKPI</a>
            </nav>

            {{-- Search + Actions --}}
            <div class="flex items-center gap-2 sm:gap-2.5">
                <form id="global-search-form" class="relative hidden md:block">
                    <input
                        id="global-search-input"
                        type="text"
                        autocomplete="off"
                        placeholder="Cari UKM, kegiatan, atau lomba..."
                        aria-label="Cari UKM, kegiatan, atau lomba"
                        class="w-60 xl:w-72 rounded-full bg-[#F1F3F6] border border-transparent focus:border-sky-400 focus:bg-white focus:ring-2 focus:ring-sky-200/60 pl-4 pr-14 py-2 text-xs text-slate-700 placeholder:text-slate-400 focus:outline-none transition-all"
                    />
                    <button
                        type="button"
                        id="btn-clear-search"
                        onclick="window.resetPencarian()"
                        aria-label="Hapus pencarian"
                        class="hidden absolute right-8 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 text-xs px-1"
                    >
                        ✕
                    </button>
                    <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </span>
                </form>

                <x-tombol-tema />

                @auth
                    <a href="{{ url('/' . auth()->user()->role) }}" class="rounded-full bg-[#132238] hover:bg-[#1e3557] px-4 py-2 text-xs font-semibold text-white transition-colors whitespace-nowrap">
                        Dashboard ({{ ucfirst(auth()->user()->role) }})
                    </a>
                @else
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex rounded-full border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                        Daftar
                    </a>
                    <a href="{{ route('login') }}" class="rounded-full bg-[#132238] hover:bg-[#1e3557] px-5 py-2 text-xs font-semibold text-white transition-colors whitespace-nowrap">
                        Login
                    </a>
                @endauth
            </div>
        </div>

        {{-- Mobile Quick Search --}}
        <div id="mobile-search-wrap" class="md:hidden px-4 pb-3">
            <div class="relative">
                <input
                    id="mobile-search-input"
                    type="text"
                    autocomplete="off"
                    placeholder="Cari UKM, kegiatan, atau lomba..."
                    aria-label="Cari UKM, kegiatan, atau lomba"
                    class="w-full rounded-full bg-[#F1F3F6] border border-transparent focus:border-sky-400 focus:ring-2 focus:ring-sky-200/60 pl-4 pr-14 py-2 text-xs text-slate-700 placeholder:text-slate-400 focus:outline-none"
                />
                <button
                    type="button"
                    id="btn-clear-mobile-search"
                    onclick="window.resetPencarian()"
                    aria-label="Hapus pencarian"
                    class="hidden absolute right-9 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 text-xs px-1"
                >
                    ✕
                </button>
                <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                </span>
            </div>
        </div>

        {{-- Dropdown Pencarian --}}
        <div id="search-dropdown-wrap" class="hidden pointer-events-none absolute inset-x-0 top-full z-40 px-4 sm:px-6 pt-2">
            <div id="search-dropdown-card" class="pointer-events-auto max-w-4xl mx-auto rounded-[22px] bg-white shadow-2xl border border-slate-200 p-4 sm:p-5 max-h-[70vh] overflow-y-auto">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span id="search-dropdown-heading" class="text-xs font-bold text-slate-800">
                        Pencarian terbaru &amp; rekomendasi
                    </span>
                    <button
                        type="button"
                        id="btn-clear-recent"
                        onclick="window.hapusRiwayatPencarian()"
                        class="hidden text-[11px] font-semibold text-slate-500 hover:text-slate-800"
                    >
                        Hapus riwayat
                    </button>
                </div>
                <div id="search-dropdown-results" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5"></div>
            </div>
        </div>
    </header>

    {{-- Inset Rounded Hero Section --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-3 pb-10">
        <div class="relative rounded-[28px] overflow-hidden min-h-[440px] sm:min-h-[530px] flex items-center justify-center text-center shadow-lg">
            <img
                src="{{ asset('images/gedung-isola.jpg') }}"
                alt="Kampus Universitas Pendidikan Indonesia Bumi Siliwangi"
                class="absolute inset-0 w-full h-full object-cover object-center"
            />
            <div class="absolute inset-0 bg-gradient-to-b from-slate-950/35 via-slate-950/45 to-slate-950/75"></div>

            <div class="relative z-10 px-5 sm:px-10 py-12 max-w-3xl mx-auto">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25 px-3.5 py-1 text-[11px] font-semibold tracking-wider uppercase text-white/95 mb-4">
                    Portal Kemahasiswaan &amp; Poin SKPI
                </span>

                <div class="inline-flex items-baseline justify-center gap-2 sm:gap-3">
                    <h1 class="font-display font-extrabold tracking-tight text-white text-5xl sm:text-7xl lg:text-[6.75rem] leading-none drop-shadow-sm">
                        SI-UKM
                    </h1>
                    <span class="font-display text-sm sm:text-xl font-bold tracking-[0.2em] text-white/90 uppercase">
                        UPI
                    </span>
                </div>

                <p class="mt-4 max-w-xl mx-auto text-sm sm:text-base text-white/90 leading-relaxed font-normal drop-shadow-xs">
                    Temukan komunitas minat bakat kampus, lihat struktur kepengurusan lengkap tiap UKM, pantau jadwal kegiatan terbuka, dan raih poin SKPI resmi.
                </p>

                <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                    <a href="#daftar-ukm" class="rounded-full !bg-white !text-[#132238] hover:!bg-slate-100 px-6 py-2.5 text-xs sm:text-sm font-bold shadow-md transition-all">
                        Jelajahi UKM
                    </a>
                    @auth
                        <a href="{{ url('/' . auth()->user()->role) }}" class="rounded-full border border-white/80 bg-white/10 backdrop-blur-sm hover:bg-white/20 px-6 py-2.5 text-xs sm:text-sm font-semibold text-white transition-all">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="rounded-full border border-white/80 bg-white/10 backdrop-blur-sm hover:bg-white/20 px-6 py-2.5 text-xs sm:text-sm font-semibold text-white transition-all">
                            Daftar Akun Mahasiswa
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 space-y-14 pb-12">
        {{-- Bagian 2: Pengenalan SI-UKM & Statistik --}}
        <section class="grid gap-10 lg:grid-cols-12 items-center pt-2">
            <div class="lg:col-span-6 space-y-6">
                <div class="space-y-3">
                    <h2 class="font-display text-2xl sm:text-[2rem] font-bold text-slate-900 leading-[1.2] tracking-tight">
                        Apa itu SI-UKM?
                    </h2>
                    <p class="text-sm text-slate-600 leading-relaxed max-w-lg">
                        SI-UKM adalah portal informasi Unit Kegiatan Mahasiswa di Universitas Pendidikan Indonesia. Mahasiswa dapat melihat profil dan susunan pengurus tiap UKM, mengecek jadwal kegiatan kampus, mencari info lomba, serta mengajukan poin SKPI secara daring.
                    </p>
                </div>

                {{-- Quick Section Icon Links --}}
                <div class="flex items-center gap-3.5 text-slate-700">
                    <a href="#daftar-ukm" title="Profil UKM" class="w-9 h-9 rounded-full border border-slate-200 flex items-center justify-center hover:bg-[#ECEFF4] transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </a>
                    <a href="#jadwal-kegiatan" title="Jadwal Kegiatan" class="w-9 h-9 rounded-full border border-slate-200 flex items-center justify-center hover:bg-[#ECEFF4] transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                    </a>
                    <a href="#info-lomba" title="Informasi Lomba" class="w-9 h-9 rounded-full border border-slate-200 flex items-center justify-center hover:bg-[#ECEFF4] transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6" />
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18" />
                            <path d="M4 22h16" />
                            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22" />
                            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22" />
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z" />
                        </svg>
                    </a>
                </div>

                {{-- 3 Metric Counters --}}
                <div class="grid grid-cols-3 gap-4 pt-2 border-t border-slate-100">
                    <div class="space-y-2 text-center sm:text-left">
                        <div class="mx-auto sm:mx-0 w-10 h-10 rounded-full bg-[#132238] text-white flex items-center justify-center shadow-xs">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="m22 11-3 3-1.5-1.5" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-display text-xl sm:text-2xl font-extrabold text-slate-900">{{ $stats['total_anggota'] }}+</div>
                            <div class="text-[11px] sm:text-xs text-slate-500 leading-snug">Anggota UKM Aktif Terdata</div>
                        </div>
                    </div>

                    <div class="space-y-2 text-center sm:text-left">
                        <div class="mx-auto sm:mx-0 w-10 h-10 rounded-full bg-[#132238] text-white flex items-center justify-center shadow-xs">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z" />
                                <path d="m12 12 8-4.5M12 12v9M12 12 4 7.5" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-display text-xl sm:text-2xl font-extrabold text-slate-900">{{ $stats['total_ukm'] }}</div>
                            <div class="text-[11px] sm:text-xs text-slate-500 leading-snug">Unit Kegiatan Mahasiswa UPI</div>
                        </div>
                    </div>

                    <div class="space-y-2 text-center sm:text-left">
                        <div class="mx-auto sm:mx-0 w-10 h-10 rounded-full bg-[#132238] text-white flex items-center justify-center shadow-xs">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4Z" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-display text-xl sm:text-2xl font-extrabold text-slate-900">{{ $stats['total_kegiatan'] + $stats['total_lomba'] }}+</div>
                            <div class="text-[11px] sm:text-xs text-slate-500 leading-snug">Agenda Kegiatan &amp; Lomba</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: 3 Stacked Slate-Blue Feature Cards --}}
            <div class="lg:col-span-6 space-y-4">
                <div class="rounded-2xl bg-[#8A9BB2] p-4 sm:p-5 flex items-center gap-4 text-white shadow-sm">
                    <div class="w-16 h-16 shrink-0 rounded-xl bg-white text-[#132238] flex items-center justify-center shadow-xs">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 6l6-3 6 3 6-3v15l-6 3-6-3-6 3V6z" />
                            <path d="M9 3v15M15 6v15" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-display font-bold text-base">Profil dan Pengurus UKM</h3>
                        <p class="text-xs text-white/90 mt-1 leading-relaxed">
                            Lihat dosen pembimbing, susunan pengurus inti, serta daftar anggota aktif di tiap UKM sebelum mendaftar.
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl bg-[#8A9BB2] p-4 sm:p-5 flex items-center gap-4 text-white shadow-sm">
                    <div class="w-16 h-16 shrink-0 rounded-xl bg-white text-[#132238] flex items-center justify-center shadow-xs">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path d="M16 2v4M8 2v4M3 10h18" />
                            <path d="m9 16 2 2 4-4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-display font-bold text-base">Pendaftaran dan Pengajuan SKPI</h3>
                        <p class="text-xs text-white/90 mt-1 leading-relaxed">
                            Daftar menjadi anggota UKM, catat keikutsertaan kegiatan atau lomba, lalu ajukan klaim poin SKPI dari akun mahasiswa.
                        </p>
                    </div>
                </div>

                <div class="rounded-2xl bg-[#8A9BB2] p-4 sm:p-5 flex items-center gap-4 text-white shadow-sm">
                    <div class="w-16 h-16 shrink-0 rounded-xl bg-white text-[#132238] flex items-center justify-center shadow-xs">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-display font-bold text-base">Verifikasi Pengurus dan Dosen</h3>
                        <p class="text-xs text-white/90 mt-1 leading-relaxed">
                            Pengajuan partisipasi diperiksa oleh pengurus UKM terlebih dahulu sebelum disahkan oleh dosen pembimbing.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Bagian 3: Daftar UKM --}}
        <section id="daftar-ukm" class="scroll-mt-32 md:scroll-mt-24 rounded-[28px] bg-[#ECEFF4] p-6 sm:p-9 space-y-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                        Profil Unit Kegiatan Mahasiswa
                    </h2>
                </div>
            </div>

            {{-- Category Filter Pills (instant client-side without refresh) --}}
            <div class="flex flex-wrap gap-2">
                @foreach ($categories as $cat)
                    <button
                        type="button"
                        data-category-btn="{{ $cat }}"
                        onclick="window.pilihKategori(@js($cat))"
                        class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition-all {{ $kategori === $cat ? 'bg-[#132238] text-white shadow-xs' : 'bg-white/90 border border-slate-200 text-slate-700 hover:bg-white' }}"
                    >
                        {{ $cat }}
                    </button>
                @endforeach
            </div>

            {{-- 4-Column Portrait Photo Cards --}}
            <div id="ukm-cards-grid" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($ukmList as $idx => $ukm)
                    @php
                        $bgImage = $resolveUkmImage($ukm->kategori, $ukm->nama_ukm);
                    @endphp
                    <button
                        type="button"
                        data-ukm-card
                        data-ukm-id="{{ $ukm->id_ukm }}"
                        data-category="{{ $ukm->kategori }}"
                        data-ukm-index="{{ $idx }}"
                        onclick="window.bukaInfoUkm({{ $ukm->id_ukm }})"
                        class="group relative rounded-2xl overflow-hidden h-[300px] text-left shadow-sm hover:shadow-xl transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-[#132238]"
                    >
                        <img
                            src="{{ $bgImage }}"
                            alt="{{ $ukm->nama_ukm }}"
                            loading="lazy"
                            class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/35 to-slate-950/10"></div>

                        {{-- Top-Right Frosted Pill --}}
                        <span class="absolute top-3.5 right-3.5 rounded-full bg-white/90 backdrop-blur-sm px-3 py-1 text-[11px] font-bold text-[#132238] shadow-xs">
                            {{ $ukm->kategori }}
                        </span>

                        {{-- Bottom Content --}}
                        <div class="absolute inset-x-0 bottom-0 p-4 text-white">
                            <h3 class="font-display text-base sm:text-lg font-bold leading-snug line-clamp-2">
                                {{ $ukm->nama_ukm }}
                            </h3>
                            <div class="mt-1.5 flex items-center gap-1.5 text-[11px] text-white/85 font-medium">
                                <span class="text-amber-400">★</span>
                                <span>{{ $ukm->jumlah_anggota }} anggota aktif</span>
                                <span class="opacity-60">•</span>
                                <span>{{ $ukm->jumlah_kegiatan }} agenda</span>
                            </div>
                            <div class="mt-1 flex items-center justify-between gap-2 text-[11px] text-white/80">
                                <span class="inline-flex items-center gap-1 truncate">
                                    <span class="text-rose-400">●</span>
                                    <span class="truncate">{{ $ukm->dosen->nama }}</span>
                                </span>
                                <span class="shrink-0 font-semibold text-white group-hover:translate-x-0.5 transition-transform">Detail →</span>
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>

            <div id="ukm-empty-search" class="hidden rounded-2xl bg-white/80 border border-slate-200 p-8 text-center text-sm text-slate-500">
                Tidak ada UKM yang cocok dengan kata kunci pencarian.
            </div>

            {{-- Bottom Row: View More + Carousel Arrows --}}
            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        id="btn-toggle-all-ukm"
                        onclick="window.toggleSemuaUkm()"
                        class="rounded-full bg-[#132238] hover:bg-[#1e3557] px-5 py-2 text-xs font-semibold text-white transition-colors"
                    >
                        Lihat semua ({{ $ukmList->count() }})
                    </button>
                    <span id="ukm-page-indicator" class="text-xs font-medium text-slate-500"></span>
                </div>

                <div id="ukm-carousel-controls" class="flex items-center gap-2">
                    <button
                        type="button"
                        onclick="window.geserUkm(-1)"
                        aria-label="Sebelumnya"
                        class="w-9 h-9 rounded-full border border-slate-300 bg-white/90 text-slate-700 hover:bg-[#132238] hover:text-white hover:border-[#132238] flex items-center justify-center transition-colors"
                    >
                        ←
                    </button>
                    <button
                        type="button"
                        onclick="window.geserUkm(1)"
                        aria-label="Berikutnya"
                        class="w-9 h-9 rounded-full border border-slate-300 bg-white/90 text-slate-700 hover:bg-[#132238] hover:text-white hover:border-[#132238] flex items-center justify-center transition-colors"
                    >
                        →
                    </button>
                </div>
            </div>
        </section>

        {{-- Bagian 4: Agenda Kegiatan Terbuka --}}
        <section id="jadwal-kegiatan" class="scroll-mt-32 md:scroll-mt-24 space-y-6">
            <div class="grid gap-5 lg:grid-cols-12">
                {{-- Left Slate-Blue Intro Card --}}
                <div class="lg:col-span-5 rounded-[24px] bg-[#8A9BB2] p-7 sm:p-8 text-white flex flex-col justify-between min-h-[300px] shadow-sm">
                    <div>
                        <span class="inline-block rounded-full bg-white/20 px-3 py-1 text-[11px] font-semibold tracking-wide">
                            Kalender Kampus
                        </span>
                        <h2 class="font-display text-2xl sm:text-3xl font-bold mt-3 tracking-tight">
                            Jadwal Kegiatan Terbuka
                        </h2>
                        <p class="text-sm text-white/90 mt-3 leading-relaxed max-w-xs">
                            Agenda pelatihan, konser, kejuaraan olahraga, hingga bakti sosial terbaru dari seluruh UKM di lingkungan UPI.
                        </p>
                    </div>

                    <div class="pt-6 flex flex-wrap items-center gap-3">
                        <button
                            type="button"
                            id="btn-toggle-all-kegiatan"
                            onclick="window.toggleSemuaKegiatan()"
                            class="rounded-full bg-[#132238] hover:bg-[#1e3557] px-5 py-2.5 text-xs font-semibold text-white transition-colors"
                        >
                            Lihat semua agenda ({{ $kegiatanList->count() }})
                        </button>
                    </div>
                </div>

                {{-- Right 2 Featured Photo-Overlay Cards --}}
                <div class="lg:col-span-7 grid gap-5 sm:grid-cols-2">
                    @foreach ($kegiatanList->take(2) as $kg)
                        @php
                            $kgImg = $resolveUkmImage($kg->ukm->kategori ?? '', $kg->ukm->nama_ukm ?? '');
                        @endphp
                        <article
                            data-kegiatan-card
                            data-kegiatan-id="{{ $kg->id_kegiatan }}"
                            class="group relative rounded-[24px] overflow-hidden min-h-[300px] shadow-sm hover:shadow-lg transition-all"
                        >
                            <img
                                src="{{ $kgImg }}"
                                alt="{{ $kg->nama_kegiatan }}"
                                loading="lazy"
                                class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/92 via-slate-950/45 to-slate-950/20"></div>

                            <div class="relative z-10 h-full p-5 sm:p-6 flex flex-col justify-between text-white">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="w-10 h-10 rounded-full bg-white/90 text-[#132238] flex items-center justify-center shadow-xs">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="4" width="18" height="18" rx="2" />
                                            <path d="M16 2v4M8 2v4M3 10h18" />
                                        </svg>
                                    </div>
                                    <span class="rounded-full bg-white/90 backdrop-blur-sm px-3 py-1 text-[11px] font-bold text-[#132238]">
                                        {{ $kg->tanggal }}
                                    </span>
                                </div>

                                <div>
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-white/80">
                                        {{ $kg->ukm->nama_ukm }}
                                    </span>
                                    <h3 class="font-display text-lg font-bold leading-snug mt-1">
                                        {{ $kg->nama_kegiatan }}
                                    </h3>
                                    <p class="text-xs text-white/85 mt-1.5 line-clamp-2 leading-relaxed">
                                        {{ $kg->lokasi }} • {{ $kg->deskripsi }}
                                    </p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            {{-- Expandable Grid for All Remaining Agenda Items --}}
            @if ($kegiatanList->count() > 2)
                <div id="daftar-kegiatan-tambahan" class="hidden grid gap-4 md:grid-cols-2 lg:grid-cols-3 pt-2">
                    @foreach ($kegiatanList->skip(2) as $kg)
                        <article
                            data-kegiatan-card
                            data-kegiatan-id="{{ $kg->id_kegiatan }}"
                            class="rounded-2xl bg-[#ECEFF4] border border-slate-200/80 p-5 flex flex-col justify-between gap-3 hover:shadow-sm transition-all"
                        >
                            <div>
                                <div class="flex items-center justify-between gap-2 text-xs mb-2">
                                    <span class="font-bold text-[#132238]">{{ $kg->ukm->nama_ukm }}</span>
                                    <span class="rounded-full bg-white px-2.5 py-0.5 font-mono text-[11px] font-semibold text-slate-700">
                                        {{ $kg->tanggal }}
                                    </span>
                                </div>
                                <h3 class="font-display font-bold text-slate-900 text-sm leading-snug">{{ $kg->nama_kegiatan }}</h3>
                                <p class="text-xs text-slate-500 mt-1.5">Lokasi: {{ $kg->lokasi }}</p>
                                <p class="text-xs text-slate-600 mt-2 line-clamp-2 leading-relaxed">{{ $kg->deskripsi }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Bagian 5: Informasi Lomba Terkini --}}
        <section id="info-lomba" class="scroll-mt-32 md:scroll-mt-24 rounded-[28px] bg-[#ECEFF4] p-6 sm:p-9 space-y-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="inline-block rounded-full bg-white px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#132238] mb-2">
                        Peluang Prestasi
                    </span>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                        Informasi Lomba Terkini
                    </h2>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($lombaList as $lb)
                    <article
                        data-lomba-card
                        data-lomba-id="{{ $lb->id_lomba }}"
                        class="rounded-2xl bg-white border border-slate-200/80 p-5 sm:p-6 shadow-xs hover:shadow-md transition-all flex flex-col justify-between gap-4"
                    >
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="font-display font-bold text-slate-900 text-base leading-snug">{{ $lb->nama_lomba }}</h3>
                                <span class="shrink-0 rounded-full bg-amber-50 border border-amber-200 px-3 py-1 text-[11px] font-bold text-amber-800">
                                    Tenggat: {{ $lb->tenggat_daftar }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 mt-1.5">Penyelenggara: <strong class="text-slate-800">{{ $lb->penyelenggara }}</strong></p>

                            @if ($lb->ukms->isNotEmpty())
                                <div class="mt-3.5 flex flex-wrap gap-1.5">
                                    @foreach ($lb->ukms as $u)
                                        <button
                                            type="button"
                                            onclick="window.bukaInfoUkm({{ $u->id_ukm }})"
                                            class="rounded-full bg-[#ECEFF4] hover:bg-[#132238] hover:text-white px-3 py-1 text-[11px] font-semibold text-[#132238] transition-colors"
                                        >
                                            {{ $u->nama_ukm }}
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3 text-xs">
                            <span class="text-slate-400">Info oleh: {{ '@' . $lb->pembuat->username }}</span>
                            <a href="{{ $lb->tautan }}" target="_blank" rel="noreferrer" class="inline-flex items-center gap-1 rounded-full bg-[#132238] hover:bg-[#1e3557] px-4 py-1.5 font-semibold text-white transition-colors">
                                Buka Tautan Lomba ↗
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- Bagian 6: Alur Poin SKPI --}}
        <section id="alur-skpi" class="scroll-mt-32 md:scroll-mt-24 pt-2 space-y-7">
            <div>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                    Raih poin SKPI semudah 1-2-3.
                </h2>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 shrink-0 rounded-xl border border-dashed border-[#8A9BB2] text-[#132238] flex items-center justify-center bg-[#ECEFF4]/60">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0Z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-display font-bold text-slate-900 text-sm sm:text-base">1. Pilih &amp; Daftar UKM</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Eksplorasi 12 UKM resmi UPI, cek struktur organisasi, dan ajukan keanggotaan melalui akun mahasiswa.
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 shrink-0 rounded-xl border border-dashed border-[#8A9BB2] text-[#132238] flex items-center justify-center bg-[#ECEFF4]/60">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 20h9" />
                            <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4Z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-display font-bold text-slate-900 text-sm sm:text-base">2. Catat Kegiatan &amp; Lomba</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Berpartisipasi dalam agenda UKM atau kompetisi eksternal lalu laporkan peran serta capaian Anda.
                        </p>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 shrink-0 rounded-xl border border-dashed border-[#8A9BB2] text-[#132238] flex items-center justify-center bg-[#ECEFF4]/60">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <path d="m9 11 3 3L22 4" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-display font-bold text-slate-900 text-sm sm:text-base">3. Validasi &amp; Raih SKPI</h3>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Pengajuan diverifikasi Pengurus UKM dan disahkan Dosen Pembimbing menjadi poin SKPI resmi.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <x-info-ukm-modal />
    <x-footer />
</div>

<script>
    (function () {
        const PAGE_SIZE = 4;
        const RECENT_KEY = 'siukm_recent_searches';
        const searchCatalog = @json($searchCatalog);

        let activeCategory = @json($kategori);
        let ukmPage = 0;
        let showAllUkm = false;
        let showAllKegiatan = false;
        let searchQuery = '';

        const ukmCards = Array.from(document.querySelectorAll('[data-ukm-card]'));
        const categoryButtons = Array.from(document.querySelectorAll('[data-category-btn]'));
        const kegiatanCards = Array.from(document.querySelectorAll('[data-kegiatan-card]'));

        const btnToggleAllUkm = document.getElementById('btn-toggle-all-ukm');
        const ukmControls = document.getElementById('ukm-carousel-controls');
        const ukmPageIndicator = document.getElementById('ukm-page-indicator');

        const kegiatanExtra = document.getElementById('daftar-kegiatan-tambahan');
        const btnToggleAllKegiatan = document.getElementById('btn-toggle-all-kegiatan');

        const desktopSearchWrap = document.getElementById('global-search-form');
        const mobileSearchWrap = document.getElementById('mobile-search-wrap');
        const desktopInput = document.getElementById('global-search-input');
        const mobileInput = document.getElementById('mobile-search-input');
        const clearDesktopBtn = document.getElementById('btn-clear-search');
        const clearMobileBtn = document.getElementById('btn-clear-mobile-search');
        const dropdownWrap = document.getElementById('search-dropdown-wrap');
        const dropdownCard = document.getElementById('search-dropdown-card');
        const searchBackdrop = document.getElementById('search-backdrop');
        const dropdownHeading = document.getElementById('search-dropdown-heading');
        const dropdownResults = document.getElementById('search-dropdown-results');
        const clearRecentBtn = document.getElementById('btn-clear-recent');

        const escHtml = (str) => String(str ?? '').replace(/[&<>"']/g, (m) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[m]));

        function getRecentSearches() {
            try {
                const raw = localStorage.getItem(RECENT_KEY);
                const parsed = raw ? JSON.parse(raw) : [];
                return Array.isArray(parsed) ? parsed : [];
            } catch (e) {
                return [];
            }
        }

        function saveRecentSearch(item) {
            try {
                const list = getRecentSearches().filter((x) => !(x.type === item.type && x.id === item.id));
                list.unshift({ type: item.type, id: item.id });
                localStorage.setItem(RECENT_KEY, JSON.stringify(list.slice(0, 6)));
            } catch (e) {}
        }

        window.hapusRiwayatPencarian = function () {
            try { localStorage.removeItem(RECENT_KEY); } catch (e) {}
            renderSearchDropdown();
        };

        function getMatchedUkmCards() {
            return ukmCards.filter((card) => {
                if (activeCategory === 'Semua') return true;
                return card.dataset.category === activeCategory;
            });
        }

        function renderCategoryButtons() {
            categoryButtons.forEach((btn) => {
                const isActive = btn.dataset.categoryBtn === activeCategory;
                btn.className = isActive
                    ? 'rounded-full px-3.5 py-1.5 text-xs font-semibold transition-all bg-[#132238] text-white shadow-xs'
                    : 'rounded-full px-3.5 py-1.5 text-xs font-semibold transition-all bg-white/90 border border-slate-200 text-slate-700 hover:bg-white';
            });
        }

        function renderUkmGrid() {
            const matched = getMatchedUkmCards();
            ukmCards.forEach((card) => card.classList.add('hidden'));

            const totalPages = Math.max(1, Math.ceil(matched.length / PAGE_SIZE));
            if (ukmPage >= totalPages) ukmPage = 0;

            if (showAllUkm || matched.length <= PAGE_SIZE) {
                matched.forEach((card) => card.classList.remove('hidden'));
            } else {
                const start = ukmPage * PAGE_SIZE;
                matched.slice(start, start + PAGE_SIZE).forEach((card) => card.classList.remove('hidden'));
            }

            if (btnToggleAllUkm) {
                if (matched.length <= PAGE_SIZE) {
                    btnToggleAllUkm.classList.add('hidden');
                } else {
                    btnToggleAllUkm.classList.remove('hidden');
                    btnToggleAllUkm.textContent = showAllUkm
                        ? 'Tampilkan ringkas (4)'
                        : `Lihat semua (${matched.length})`;
                }
            }

            if (ukmControls) {
                ukmControls.classList.toggle('hidden', showAllUkm || matched.length <= PAGE_SIZE);
            }

            if (ukmPageIndicator) {
                ukmPageIndicator.textContent = !showAllUkm && matched.length > PAGE_SIZE
                    ? `Halaman ${ukmPage + 1} dari ${totalPages}`
                    : '';
            }
        }

        function renderKegiatanToggle() {
            if (kegiatanExtra) {
                kegiatanExtra.classList.toggle('hidden', !showAllKegiatan);
            }
            if (btnToggleAllKegiatan) {
                btnToggleAllKegiatan.textContent = showAllKegiatan
                    ? 'Tampilkan ringkas'
                    : `Lihat semua agenda (${kegiatanCards.length})`;
            }
        }

        window.pilihKategori = function (cat) {
            activeCategory = cat;
            ukmPage = 0;
            renderCategoryButtons();
            renderUkmGrid();

            try {
                const url = new URL(window.location.href);
                if (cat === 'Semua') {
                    url.searchParams.delete('kategori');
                } else {
                    url.searchParams.set('kategori', cat);
                }
                window.history.replaceState(null, '', url.toString());
            } catch (e) {}
        };

        window.geserUkm = function (delta) {
            const matched = getMatchedUkmCards();
            const totalPages = Math.max(1, Math.ceil(matched.length / PAGE_SIZE));
            ukmPage = (ukmPage + delta + totalPages) % totalPages;
            renderUkmGrid();
        };

        window.toggleSemuaUkm = function () {
            showAllUkm = !showAllUkm;
            renderUkmGrid();
        };

        window.toggleSemuaKegiatan = function () {
            showAllKegiatan = !showAllKegiatan;
            renderKegiatanToggle();
        };

        function highlightElement(el) {
            if (!el) return;
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            el.classList.add('ring-4', 'ring-sky-400', 'ring-offset-2');
            setTimeout(() => {
                el.classList.remove('ring-4', 'ring-sky-400', 'ring-offset-2');
            }, 2200);
        }

        window.pilihOpsiPencarian = function (type, id) {
            const item = searchCatalog.find((x) => x.type === type && x.id === id);
            if (item) saveRecentSearch(item);
            closeSearchDropdown();

            if (type === 'ukm') {
                window.bukaInfoUkm(id);
                return;
            }
            if (type === 'kegiatan') {
                showAllKegiatan = true;
                renderKegiatanToggle();
                const target = document.querySelector(`[data-kegiatan-id="${id}"]`);
                highlightElement(target);
                return;
            }
            if (type === 'lomba') {
                const target = document.querySelector(`[data-lomba-id="${id}"]`);
                highlightElement(target);
            }
        };

        function openSearchDropdown() {
            if (!dropdownWrap) return;
            dropdownWrap.classList.remove('hidden');
            if (searchBackdrop) searchBackdrop.classList.remove('hidden');
            renderSearchDropdown();
        }

        function closeSearchDropdown() {
            if (!dropdownWrap) return;
            dropdownWrap.classList.add('hidden');
            if (searchBackdrop) searchBackdrop.classList.add('hidden');
        }

        window.tutupDropdownPencarian = function () {
            closeSearchDropdown();
            if (desktopInput) desktopInput.blur();
            if (mobileInput) mobileInput.blur();
        };

        function isTargetInsideSearch(target) {
            if (!target) return false;
            return Boolean(
                (desktopSearchWrap && desktopSearchWrap.contains(target)) ||
                (mobileSearchWrap && mobileSearchWrap.contains(target)) ||
                (dropdownCard && dropdownCard.contains(target))
            );
        }

        function renderSearchDropdown() {
            if (!dropdownResults || !dropdownHeading) return;

            const q = searchQuery.trim().toLowerCase();
            let items = [];

            if (q.length === 0) {
                const recentRefs = getRecentSearches();
                const recentItems = recentRefs
                    .map((r) => searchCatalog.find((x) => x.type === r.type && x.id === r.id))
                    .filter(Boolean);

                if (recentItems.length > 0) {
                    dropdownHeading.textContent = 'Pencarian terbaru';
                    if (clearRecentBtn) clearRecentBtn.classList.remove('hidden');
                    const extra = searchCatalog.filter((x) => !recentItems.some((r) => r.type === x.type && r.id === x.id)).slice(0, Math.max(0, 8 - recentItems.length));
                    items = [...recentItems, ...extra];
                } else {
                    dropdownHeading.textContent = 'Rekomendasi UKM, Agenda & Lomba';
                    if (clearRecentBtn) clearRecentBtn.classList.add('hidden');
                    items = searchCatalog.slice(0, 8);
                }
            } else {
                if (clearRecentBtn) clearRecentBtn.classList.add('hidden');
                items = searchCatalog.filter((x) => x.search.includes(q)).slice(0, 10);
                dropdownHeading.textContent = items.length > 0
                    ? `Hasil pencarian (${items.length})`
                    : `Tidak ditemukan hasil untuk "${searchQuery.trim()}"`;
            }

            if (items.length === 0) {
                dropdownResults.innerHTML = `<div class="sm:col-span-2 rounded-xl bg-[#F8F9FB] px-4 py-6 text-center text-xs text-slate-500">Coba kata kunci lain seperti nama UKM (LEPPIM, KABUMI, Mahacita), olahraga, atau nama lomba.</div>`;
                return;
            }

            dropdownResults.innerHTML = items.map((item) => `
                <button
                    type="button"
                    onclick="window.pilihOpsiPencarian('${escHtml(item.type)}', ${Number(item.id)})"
                    class="w-full rounded-xl bg-[#F8F9FB] hover:bg-[#ECEFF4] p-2.5 flex items-center gap-3 text-left transition-colors group"
                >
                    <img
                        src="${escHtml(item.image)}"
                        alt="${escHtml(item.title)}"
                        class="w-11 h-11 rounded-lg object-cover shrink-0 bg-slate-200"
                    />
                    <div class="min-w-0 flex-1">
                        <div class="text-xs font-bold text-slate-900 truncate group-hover:text-[#132238]">${escHtml(item.title)}</div>
                        <div class="text-[11px] text-slate-500 truncate mt-0.5">${escHtml(item.subtitle)}</div>
                    </div>
                </button>
            `).join('');
        }

        function syncClearButtons() {
            const hasText = searchQuery.trim().length > 0;
            if (clearDesktopBtn) clearDesktopBtn.classList.toggle('hidden', !hasText);
            if (clearMobileBtn) clearMobileBtn.classList.toggle('hidden', !hasText);
        }

        window.resetPencarian = function () {
            searchQuery = '';
            if (desktopInput) desktopInput.value = '';
            if (mobileInput) mobileInput.value = '';
            syncClearButtons();
            window.tutupDropdownPencarian();
        };

        function handleSearchInput(val) {
            searchQuery = val;
            syncClearButtons();
            openSearchDropdown();
        }

        if (desktopInput) {
            desktopInput.addEventListener('focus', openSearchDropdown);
            desktopInput.addEventListener('input', (e) => {
                if (mobileInput) mobileInput.value = e.target.value;
                handleSearchInput(e.target.value);
            });
            desktopInput.addEventListener('focusout', () => {
                setTimeout(() => {
                    if (!isTargetInsideSearch(document.activeElement)) {
                        closeSearchDropdown();
                    }
                }, 150);
            });
        }

        if (mobileInput) {
            mobileInput.addEventListener('focus', openSearchDropdown);
            mobileInput.addEventListener('input', (e) => {
                if (desktopInput) desktopInput.value = e.target.value;
                handleSearchInput(e.target.value);
            });
            mobileInput.addEventListener('focusout', () => {
                setTimeout(() => {
                    if (!isTargetInsideSearch(document.activeElement)) {
                        closeSearchDropdown();
                    }
                }, 150);
            });
        }

        const searchForm = document.getElementById('global-search-form');
        if (searchForm) {
            searchForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const q = searchQuery.trim().toLowerCase();
                if (!q) {
                    openSearchDropdown();
                    return;
                }
                const firstMatch = searchCatalog.find((x) => x.search.includes(q));
                if (firstMatch) {
                    window.pilihOpsiPencarian(firstMatch.type, firstMatch.id);
                }
            });
        }

        document.addEventListener('pointerdown', (e) => {
            if (!isTargetInsideSearch(e.target)) {
                window.tutupDropdownPencarian();
            }
        });

        document.addEventListener('click', (e) => {
            if (!isTargetInsideSearch(e.target)) {
                closeSearchDropdown();
            }
        });

        window.addEventListener('blur', () => {
            closeSearchDropdown();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                window.tutupDropdownPencarian();
            }
        });

        renderCategoryButtons();
        renderUkmGrid();
        renderKegiatanToggle();
        syncClearButtons();
    })();
</script>
@endsection
