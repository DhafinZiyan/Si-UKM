@extends('layouts.app')

@section('title', $ukm->nama_ukm . ' | SI-UKM UPI')

@section('content')
<div class="min-h-screen bg-white">
    <header class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('guest.index') }}" class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-4 py-1.5 text-xs font-semibold text-[#132238] hover:bg-[#ECEFF4] transition-colors">
                ← Kembali ke Beranda
            </a>
            <x-tombol-tema />
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div class="rounded-[24px] bg-white border border-slate-200 p-6 sm:p-8 space-y-6 shadow-xs">
            <div>
                <span class="inline-block rounded-full bg-[#ECEFF4] px-3 py-1 text-[11px] font-bold uppercase tracking-wide text-[#132238]">{{ $ukm->kategori }}</span>
                <h1 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 mt-2">{{ $ukm->nama_ukm }}</h1>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                <div class="md:col-span-2 rounded-2xl bg-[#ECEFF4] p-5 border border-slate-200/80 text-sm text-slate-600 leading-relaxed">
                    <div class="font-bold text-slate-900 mb-1.5">Deskripsi Organisasi</div>
                    {{ $ukm->deskripsi }}
                </div>
                <div class="rounded-2xl bg-[#8A9BB2] p-5 text-xs text-white flex flex-col justify-between">
                    <div>
                        <div class="font-semibold uppercase tracking-wider text-white/80">Dosen Pembimbing</div>
                        <div class="text-sm font-bold mt-1">{{ $ukm->dosen->nama }}</div>
                        <div class="text-white/85 mt-0.5">NIP: {{ $ukm->dosen->nip }}</div>
                    </div>
                    <div class="mt-3 inline-flex w-fit rounded-full bg-white/20 px-3 py-1 font-semibold">
                        Anggota Aktif: {{ $anggota->count() }} orang
                    </div>
                </div>
            </div>

            <div>
                <h2 class="font-display text-base font-bold text-slate-900 mb-3">Struktur Organisasi</h2>
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($pengurus as $p)
                        <div class="rounded-2xl p-3.5 border text-xs {{ in_array($p['jabatan'], ['Ketua Umum', 'Wakil Ketua']) ? 'bg-[#132238] text-white border-[#132238]' : 'bg-[#ECEFF4] text-slate-800 border-slate-200' }}">
                            <div class="font-semibold opacity-85">{{ $p['jabatan'] }}</div>
                            <div class="font-bold text-sm mt-0.5">{{ $p['nama'] }}</div>
                            <div class="opacity-80 mt-0.5">{{ $p['nim'] }} • {{ $p['prodi'] }} ({{ $p['fakultas'] }})</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <h2 class="font-display text-base font-bold text-slate-900 mb-3">Daftar Anggota ({{ $anggota->count() }})</h2>
                <div class="overflow-x-auto rounded-2xl border border-slate-200">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-100 uppercase text-slate-600">
                            <tr>
                                <th class="px-3 py-2.5">No</th>
                                <th class="px-3 py-2.5">NIM</th>
                                <th class="px-3 py-2.5">Nama</th>
                                <th class="px-3 py-2.5">Prodi</th>
                                <th class="px-3 py-2.5">Fakultas</th>
                                <th class="px-3 py-2.5">Jabatan</th>
                                <th class="px-3 py-2.5">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($anggota as $i => $a)
                                <tr>
                                    <td class="px-3 py-2 text-slate-500">{{ $i + 1 }}</td>
                                    <td class="px-3 py-2 font-mono">{{ $a['nim'] }}</td>
                                    <td class="px-3 py-2 font-medium text-slate-900">{{ $a['nama'] }}</td>
                                    <td class="px-3 py-2 text-slate-600">{{ $a['prodi'] }}</td>
                                    <td class="px-3 py-2 font-medium text-slate-700">{{ $a['fakultas'] }}</td>
                                    <td class="px-3 py-2 font-semibold text-indigo-700">{{ $a['jabatan'] }}</td>
                                    <td class="px-3 py-2"><x-label-status :nilai="$a['status']" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
    <x-footer />
</div>
@endsection
