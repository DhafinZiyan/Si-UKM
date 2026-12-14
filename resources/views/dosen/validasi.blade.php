@extends('layouts.dashboard')

@section('title', 'Validasi Akhir SKPI | SI-UKM')
@section('page-title', 'Validasi Akhir & Penetapan Poin SKPI')
@section('page-subtitle', 'Sahkan klaim berstatus diverifikasi dan tetapkan bobot poin SKPI mahasiswa')
@section('sidebar-menu')
    @include('dosen._sidebar')
@endsection

@section('dashboard-content')
<div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-100 text-xs uppercase text-slate-600">
            <tr>
                <th class="px-4 py-3">Mahasiswa</th>
                <th class="px-4 py-3">Kegiatan / Lomba</th>
                <th class="px-4 py-3">Peran &amp; Sertifikat</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Poin SKPI</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($items as $item)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <div class="font-semibold text-slate-900">{{ $item->mahasiswa->nama }}</div>
                        <div class="text-xs text-slate-500">{{ $item->mahasiswa->nim }} • {{ $item->mahasiswa->prodi }}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-slate-800">{{ $item->kegiatan?->nama_kegiatan ?? $item->lomba?->nama_lomba }}</div>
                        <div class="text-xs text-slate-500">{{ $item->kegiatan?->ukm?->nama_ukm ?? $item->lomba?->penyelenggara }}</div>
                    </td>
                    <td class="px-4 py-3 space-y-1">
                        <div class="text-xs font-semibold text-slate-800">{{ $item->peran }}</div>
                        @if ($item->file_sertifikat)
                            <a href="{{ route('partisipasi.sertifikat', $item->id_partisipasi) }}" target="_blank" class="inline-flex items-center gap-1 rounded-md bg-indigo-50 border border-indigo-200 px-2 py-0.5 text-[11px] font-semibold text-indigo-700 hover:bg-indigo-100">
                                Lihat Sertifikat ↗
                            </a>
                        @else
                            <div class="text-xs text-slate-400">Belum ada file sertifikat</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 space-y-1">
                        <x-label-status :nilai="$item->status" />
                        @if ($item->verifikator)
                            <div class="text-[11px] text-slate-500">Verif: {{ $item->verifikator->nama }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if ($item->status === 'diverifikasi')
                            <form id="form-val-{{ $item->id_partisipasi }}" method="POST" action="{{ route('dosen.validasi.approve', $item->id_partisipasi) }}">
                                @csrf
                                @method('PUT')
                                <input type="number" name="poin_skpi" min="1" max="100" value="{{ $item->poin_skpi > 0 ? $item->poin_skpi : 15 }}" class="w-20 rounded-lg border border-slate-300 px-2.5 py-1 text-sm font-semibold" />
                            </form>
                        @else
                            <span class="font-bold text-indigo-700">{{ $item->poin_skpi }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        @if ($item->status === 'diverifikasi')
                            <button form="form-val-{{ $item->id_partisipasi }}" type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white">
                                Sahkan Valid
                            </button>
                        @else
                            <span class="text-xs text-slate-400">{{ $item->status === 'valid' ? 'Sudah Sah' : 'Menunggu Pengurus' }}</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
