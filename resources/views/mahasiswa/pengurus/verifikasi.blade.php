@extends('layouts.dashboard')

@section('title', 'Verifikasi Partisipasi Tahap 1 | SI-UKM')
@section('page-title', 'Verifikasi Partisipasi Anggota (Tahap 1)')
@section('page-subtitle', 'Verifikasi klaim pending agar diteruskan ke Dosen Pembimbing untuk penetapan poin SKPI')
@section('sidebar-menu')
    @include('mahasiswa._sidebar')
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
                        <div class="text-xs text-slate-500">{{ $item->kegiatan?->ukm?->nama_ukm ?? 'Lomba Eksternal' }}</div>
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
                            <div class="text-[11px] text-slate-500">Oleh: {{ $item->verifikator->nama }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        @if ($item->status === 'pending')
                            <form method="POST" action="{{ route('mahasiswa.pengurus.verifikasi.approve', $item->id_partisipasi) }}">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="rounded-lg bg-sky-600 hover:bg-sky-700 px-3 py-1.5 text-xs font-semibold text-white">
                                    Verifikasi Tahap 1
                                </button>
                            </form>
                        @else
                            <span class="text-xs text-slate-400">Sudah diproses</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
