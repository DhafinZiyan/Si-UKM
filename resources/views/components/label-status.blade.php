@props(['nilai' => ''])

@php
    $map = [
        'aktif' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'valid' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'diverifikasi' => 'bg-sky-100 text-sky-800 border-sky-200',
        'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
        'ditolak' => 'bg-rose-100 text-rose-800 border-rose-200',
        'admin' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
        'dosen' => 'bg-teal-100 text-teal-800 border-teal-200',
        'mahasiswa' => 'bg-slate-100 text-slate-800 border-slate-200',
    ];
    $cls = $map[strtolower((string) $nilai)] ?? 'bg-slate-100 text-slate-700 border-slate-200';
@endphp

<span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold border capitalize {{ $cls }}">
    {{ $nilai }}
</span>
