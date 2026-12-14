@extends('layouts.dashboard')

@section('title', 'Portal Mahasiswa — SI-UKM')
@section('page-title', 'Portal Mahasiswa')
@section('page-subtitle', 'Pantau poin SKPI valid, keanggotaan UKM, jadwal kegiatan & rekomendasi lomba')
@section('sidebar-menu')
    @include('mahasiswa._sidebar')
@endsection

@section('dashboard-content')
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-2xl bg-gradient-to-br from-indigo-600 to-indigo-700 text-white p-5 shadow-sm">
        <div class="text-xs font-semibold uppercase tracking-wider text-indigo-100">Total Poin SKPI Valid</div>
        <div class="text-3xl font-extrabold mt-2">{{ $totalPoinSkpi }}</div>
        <div class="text-xs text-indigo-100 mt-1">{{ $klaimValid }} klaim sudah disahkan dosen</div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold uppercase text-slate-500">UKM Diikuti (Aktif)</div>
        <div class="text-3xl font-bold text-slate-900 mt-2">{{ $keanggotaan->where('status', 'aktif')->count() }}</div>
        <div class="text-xs text-slate-500 mt-1">{{ $keanggotaan->where('status', 'pending')->count() }} pendaftaran menunggu persetujuan</div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold uppercase text-slate-500">Klaim Diverifikasi</div>
        <div class="text-3xl font-bold text-sky-700 mt-2">{{ $klaimDiverifikasi }}</div>
        <div class="text-xs text-slate-500 mt-1">Menunggu validasi Dosen Pembimbing</div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
        <div class="text-xs font-semibold uppercase text-slate-500">Klaim Pending</div>
        <div class="text-3xl font-bold text-amber-600 mt-2">{{ $klaimPending }}</div>
        <div class="text-xs text-slate-500 mt-1">Menunggu verifikasi Pengurus UKM</div>
    </div>
</div>

<div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm space-y-3">
    <h2 class="text-base font-bold text-slate-900">Keanggotaan UKM Saya</h2>
    @if ($keanggotaan->isEmpty())
        <p class="text-sm text-slate-500">Anda belum bergabung dengan UKM mana pun. Silakan buka menu Daftar 12 UKM.</p>
    @else
        <div class="grid gap-3 md:grid-cols-2">
            @foreach ($keanggotaan as $k)
                <div class="rounded-xl border border-slate-200 p-4 flex items-start justify-between gap-3">
                    <div>
                        <div class="font-bold text-sm text-slate-900">{{ $k->ukm->nama_ukm }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">{{ $k->ukm->kategori }} • Pembina: {{ $k->ukm->dosen->nama }}</div>
                        <div class="text-xs font-semibold text-indigo-700 mt-1.5">Jabatan: {{ $k->jabatan }}</div>
                    </div>
                    <x-label-status :nilai="$k->status" />
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm space-y-3">
        <h2 class="text-base font-bold text-slate-900">Jadwal Kegiatan UKM Saya</h2>
        @if ($jadwalKegiatan->isEmpty())
            <p class="text-sm text-slate-500">Belum ada jadwal kegiatan untuk UKM aktif Anda.</p>
        @else
            <div class="space-y-2.5">
                @foreach ($jadwalKegiatan as $kg)
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-3.5">
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-semibold text-indigo-600">{{ $kg->ukm->nama_ukm }}</span>
                            <span class="font-mono text-slate-600">{{ $kg->tanggal }}</span>
                        </div>
                        <div class="font-bold text-sm text-slate-900">{{ $kg->nama_kegiatan }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">Lokasi: {{ $kg->lokasi }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm space-y-3">
        <h2 class="text-base font-bold text-slate-900">Rekomendasi Lomba UKM Saya</h2>
        @if ($rekomendasiLomba->isEmpty())
            <p class="text-sm text-slate-500">Belum ada rekomendasi lomba untuk UKM aktif Anda.</p>
        @else
            <div class="space-y-2.5">
                @foreach ($rekomendasiLomba as $lb)
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-3.5">
                        <div class="flex items-center justify-between gap-2 text-xs mb-1">
                            <span class="font-semibold text-teal-700">{{ $lb->ukms->pluck('nama_ukm')->join(', ') }}</span>
                            <span class="text-amber-700 font-semibold">Tenggat: {{ $lb->tenggat_daftar }}</span>
                        </div>
                        <div class="font-bold text-sm text-slate-900">{{ $lb->nama_lomba }}</div>
                        <div class="flex items-center justify-between mt-1.5 text-xs">
                            <span class="text-slate-500">{{ $lb->penyelenggara }}</span>
                            <a href="{{ $lb->tautan }}" target="_blank" rel="noreferrer" class="font-semibold text-indigo-600 hover:underline">Tautan ↗</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
