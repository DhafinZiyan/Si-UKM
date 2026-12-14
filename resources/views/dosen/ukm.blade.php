@extends('layouts.dashboard')

@section('title', 'UKM Bimbingan — SI-UKM')
@section('page-title', 'Portal Dosen Pembimbing')
@section('page-subtitle', 'Pantau struktur organisasi UKM bimbingan dan daftar anggotanya')
@section('sidebar-menu')
    @include('dosen._sidebar')
@endsection

@section('dashboard-content')
@forelse ($ukmList as $u)
    @php
        $anggota = $u->anggotaAktif;
        $pengurus = $anggota->filter(fn ($k) => $k->jabatan !== 'Anggota Biasa');
    @endphp
    <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <span class="rounded-full bg-teal-50 border border-teal-200 px-2.5 py-0.5 text-xs font-semibold text-teal-700">{{ $u->kategori }}</span>
                <h2 class="text-lg font-bold text-slate-900 mt-1">{{ $u->nama_ukm }}</h2>
                <p class="text-sm text-slate-600">{{ $u->deskripsi }}</p>
            </div>
            <button type="button" onclick="window.bukaInfoUkm({{ $u->id_ukm }})" class="shrink-0 rounded-lg bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-xs font-semibold text-white">
                Lihat Semua {{ $anggota->count() }} Anggota & Bagan
            </button>
        </div>

        <div>
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Pengurus Inti ({{ $pengurus->count() }})</h3>
            <div class="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($pengurus as $p)
                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
                        <div class="text-xs font-semibold text-indigo-700">{{ $p->jabatan }}</div>
                        <div class="text-sm font-bold text-slate-900 mt-0.5">{{ $p->mahasiswa->nama }}</div>
                        <div class="text-xs text-slate-500">{{ $p->mahasiswa->nim }} • {{ $p->mahasiswa->prodi }} ({{ $p->mahasiswa->fakultas }})</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@empty
    <div class="rounded-2xl bg-white border border-slate-200 p-6 text-sm text-slate-500">
        Anda belum ditugaskan sebagai pembimbing UKM mana pun.
    </div>
@endforelse

<x-info-ukm-modal />
@endsection
