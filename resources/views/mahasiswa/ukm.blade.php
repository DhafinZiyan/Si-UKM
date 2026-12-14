@extends('layouts.dashboard')

@section('title', 'Daftar 12 UKM — SI-UKM')
@section('page-title', 'Daftar 12 UKM UPI')
@section('page-subtitle', 'Lihat detail struktur organisasi dan daftarkan diri Anda menjadi anggota')
@section('sidebar-menu')
    @include('mahasiswa._sidebar')
@endsection

@section('dashboard-content')
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($ukmList as $u)
        @php $mine = $myMemberships->get($u->id_ukm); @endphp
        <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm flex flex-col justify-between gap-4">
            <div>
                <div class="flex items-center justify-between gap-2 mb-2">
                    <span class="rounded-full bg-indigo-50 text-indigo-700 px-2.5 py-0.5 text-xs font-semibold">{{ $u->kategori }}</span>
                    @if ($mine)
                        <x-label-status :nilai="$mine->status" />
                    @endif
                </div>
                <h3 class="font-bold text-slate-900">{{ $u->nama_ukm }}</h3>
                <p class="text-xs text-slate-500 mt-1">Pembina: {{ $u->dosen->nama }} • {{ $u->jumlah_anggota }} anggota aktif</p>
                <p class="text-sm text-slate-600 mt-2 line-clamp-3">{{ $u->deskripsi }}</p>
                @if ($mine && $mine->status === 'aktif')
                    <p class="mt-2 text-xs font-semibold text-indigo-700">Jabatan Anda: {{ $mine->jabatan }}</p>
                @endif
            </div>

            <div class="flex items-center gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="window.bukaInfoUkm({{ $u->id_ukm }})" class="flex-1 rounded-lg border border-slate-300 hover:bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700">
                    Detail & Struktur
                </button>
                @if (! $mine || $mine->status === 'ditolak')
                    <form method="POST" action="{{ route('mahasiswa.keanggotaan.store') }}" class="flex-1">
                        @csrf
                        <input type="hidden" name="id_ukm" value="{{ $u->id_ukm }}" />
                        <button type="submit" class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-700 px-3 py-2 text-xs font-semibold text-white">
                            {{ $mine && $mine->status === 'ditolak' ? 'Daftar Ulang' : 'Daftar Anggota' }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endforeach
</div>

<x-info-ukm-modal />
@endsection
