@extends('layouts.dashboard')

@section('title', 'Kelola Anggota & Struktur — SI-UKM')
@section('page-title', 'Anggota & Struktur Organisasi UKM')
@section('page-subtitle', 'Terima/tolak pendaftar baru dan atur jabatan struktur organisasi UKM Anda')
@section('sidebar-menu')
    @include('mahasiswa._sidebar')
@endsection

@section('dashboard-content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h2 class="text-base font-bold text-slate-900">Kelola Pendaftar & Struktur Jabatan</h2>
    <form method="GET" action="{{ route('mahasiswa.pengurus.keanggotaan') }}">
        <select name="id_ukm" onchange="this.form.submit()" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="semua" {{ $filterUkm === 'semua' ? 'selected' : '' }}>Semua UKM Dikelola ({{ $ukmPengurus->count() }})</option>
            @foreach ($ukmPengurus as $up)
                <option value="{{ $up->id_ukm }}" {{ (string) $filterUkm === (string) $up->id_ukm ? 'selected' : '' }}>{{ $up->ukm->nama_ukm }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-100 text-xs uppercase text-slate-600">
            <tr>
                <th class="px-4 py-3">Mahasiswa</th>
                <th class="px-4 py-3">UKM</th>
                <th class="px-4 py-3">Jabatan Struktur</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Diproses Oleh</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($rows as $r)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <div class="font-semibold text-slate-900">{{ $r->mahasiswa->nama }}</div>
                        <div class="text-xs text-slate-500">{{ $r->mahasiswa->nim }} • {{ $r->mahasiswa->prodi }} ({{ $r->mahasiswa->fakultas }})</div>
                    </td>
                    <td class="px-4 py-3 text-xs font-medium text-slate-700">{{ $r->ukm->nama_ukm }}</td>
                    <td class="px-4 py-3">
                        <form id="form-ang-{{ $r->id_keanggotaan }}" method="POST" action="{{ route('mahasiswa.pengurus.keanggotaan.update', $r->id_keanggotaan) }}">
                            @csrf
                            @method('PUT')
                            <select name="jabatan" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                @foreach ($jabatanOptions as $j)
                                    <option value="{{ $j }}" {{ $r->jabatan === $j ? 'selected' : '' }}>{{ $j }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <select form="form-ang-{{ $r->id_keanggotaan }}" name="status" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs">
                                @foreach (['pending', 'aktif', 'ditolak'] as $st)
                                    <option value="{{ $st }}" {{ $r->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                            <x-label-status :nilai="$r->status" />
                        </div>
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-500">{{ $r->pemroses?->nama ?? '-' }}</td>
                    <td class="px-4 py-3 text-right">
                        <button form="form-ang-{{ $r->id_keanggotaan }}" type="submit" class="rounded-lg bg-indigo-600 hover:bg-indigo-700 px-3 py-1.5 text-xs font-semibold text-white">
                            Simpan
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
