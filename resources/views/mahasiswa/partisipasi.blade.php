@extends('layouts.dashboard')

@section('title', 'Klaim Partisipasi SKPI | SI-UKM')
@section('page-title', 'Klaim Partisipasi SKPI')
@section('page-subtitle', 'Ajukan, ubah, atau hapus klaim kegiatan dan lomba (khusus status pending)')
@section('sidebar-menu')
    @include('mahasiswa._sidebar')
@endsection

@section('dashboard-content')
<form id="form-partisipasi" method="POST" action="{{ route('mahasiswa.partisipasi.store') }}" enctype="multipart/form-data" class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm space-y-4">
    @csrf
    <input type="hidden" name="_method" id="part-method" value="POST" />
    <input type="hidden" name="sumber" id="part-sumber" value="kegiatan" />

    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 id="part-form-title" class="text-base font-bold text-slate-900">Ajukan Klaim Partisipasi SKPI</h2>
        <div class="flex items-center gap-2">
            <button type="button" id="btn-batal-part" onclick="resetFormPart()" class="hidden text-xs font-semibold text-slate-500 hover:text-slate-800 mr-2">Batal Edit</button>
            <div class="inline-flex rounded-xl bg-slate-100 p-1">
                <button type="button" id="tab-sumber-kegiatan" onclick="setSumber('kegiatan')" class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors bg-indigo-600 text-white">
                    Kegiatan UKM
                </button>
                <button type="button" id="tab-sumber-lomba" onclick="setSumber('lomba')" class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors text-slate-600 hover:text-slate-900">
                    Lomba Eksternal
                </button>
            </div>
        </div>
    </div>

    {{-- Pilihan Kegiatan UKM (Kartu Radio, bukan dropdown) --}}
    <div id="wrap-part-kegiatan" class="space-y-2">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <label class="text-xs font-semibold text-slate-700">Pilih Kegiatan UKM Aktif Anda</label>
            <input id="cari-kegiatan-part" type="text" placeholder="Cari kegiatan atau UKM..." class="w-full sm:w-64 rounded-lg border border-slate-300 px-3 py-1.5 text-xs" />
        </div>
        @if ($kegiatanOptions->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 p-4 text-xs text-slate-500">
                Belum ada kegiatan pada UKM aktif Anda. Daftar UKM terlebih dahulu atau pilih tab Lomba Eksternal.
            </div>
        @else
            <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3 max-h-52 overflow-y-auto p-0.5">
                @foreach ($kegiatanOptions as $k)
                    <label
                        data-kg-opt
                        data-search="{{ strtolower($k->nama_kegiatan . ' ' . $k->ukm->nama_ukm . ' ' . $k->tanggal . ' ' . $k->lokasi) }}"
                        class="flex items-start gap-2.5 rounded-xl border border-slate-200 p-3 text-xs cursor-pointer hover:bg-slate-50 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50 transition-colors"
                    >
                        <input type="radio" name="id_kegiatan" value="{{ $k->id_kegiatan }}" class="mt-0.5 text-indigo-600 focus:ring-indigo-500" />
                        <span class="min-w-0">
                            <span class="block font-bold text-slate-900 line-clamp-1">{{ $k->nama_kegiatan }}</span>
                            <span class="block text-[11px] font-medium text-indigo-700 mt-0.5">{{ $k->ukm->nama_ukm }}</span>
                            <span class="block text-[11px] text-slate-500 mt-0.5">{{ $k->tanggal }} • {{ $k->lokasi }}</span>
                        </span>
                    </label>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Pilihan Lomba Eksternal (Kartu Radio, bukan dropdown) --}}
    <div id="wrap-part-lomba" class="hidden space-y-2">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <label class="text-xs font-semibold text-slate-700">Pilih Lomba Eksternal</label>
            <input id="cari-lomba-part" type="text" placeholder="Cari nama lomba atau penyelenggara..." class="w-full sm:w-64 rounded-lg border border-slate-300 px-3 py-1.5 text-xs" />
        </div>
        <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3 max-h-52 overflow-y-auto p-0.5">
            @foreach ($lombaOptions as $l)
                <label
                    data-lb-opt
                    data-search="{{ strtolower($l->nama_lomba . ' ' . $l->penyelenggara . ' ' . $l->tenggat_daftar) }}"
                    class="flex items-start gap-2.5 rounded-xl border border-slate-200 p-3 text-xs cursor-pointer hover:bg-slate-50 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50 transition-colors"
                >
                    <input type="radio" name="id_lomba" value="{{ $l->id_lomba }}" class="mt-0.5 text-indigo-600 focus:ring-indigo-500" />
                    <span class="min-w-0">
                        <span class="block font-bold text-slate-900 line-clamp-1">{{ $l->nama_lomba }}</span>
                        <span class="block text-[11px] text-slate-500 mt-0.5">{{ $l->penyelenggara }}</span>
                        <span class="block text-[11px] font-medium text-amber-700 mt-0.5">Tenggat: {{ $l->tenggat_daftar }}</span>
                    </span>
                </label>
            @endforeach
        </div>
    </div>

    <div class="grid gap-3 sm:grid-cols-2">
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Peran</label>
            <input id="part-peran" type="text" name="peran" required placeholder="Contoh: Ketua Panitia / Peserta" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" />
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">File Sertifikat (PDF, JPG, PNG • maks 5 MB)</label>
            <input id="part-sertifikat" type="file" name="sertifikat" accept=".pdf,.jpg,.jpeg,.png" required class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs file:mr-3 file:rounded-md file:border-0 file:bg-indigo-50 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100" />
            <p id="part-sertifikat-note" class="hidden text-[11px] text-slate-500 mt-1">Kosongkan jika tetap memakai file sertifikat sebelumnya.</p>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <span class="text-xs text-slate-500">Catatan: Klaim hanya dapat diubah atau dihapus selama status masih <strong>pending</strong>.</span>
        <button id="part-submit-btn" type="submit" class="rounded-lg bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-sm font-semibold text-white">Kirim Klaim</button>
    </div>
</form>

<div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-100 text-xs uppercase text-slate-600">
            <tr>
                <th class="px-4 py-3">Kegiatan / Lomba</th>
                <th class="px-4 py-3">Peran &amp; Sertifikat</th>
                <th class="px-4 py-3">Poin SKPI</th>
                <th class="px-4 py-3">Status &amp; Pemeriksa</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($items as $item)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <div class="font-semibold text-slate-900">{{ $item->kegiatan?->nama_kegiatan ?? $item->lomba?->nama_lomba ?? '-' }}</div>
                        <div class="text-xs text-slate-500">{{ $item->kegiatan?->ukm?->nama_ukm ?? $item->lomba?->penyelenggara }}</div>
                    </td>
                    <td class="px-4 py-3 space-y-1">
                        <div class="font-medium text-slate-800">{{ $item->peran }}</div>
                        @if ($item->file_sertifikat)
                            <a href="{{ route('partisipasi.sertifikat', $item->id_partisipasi) }}" target="_blank" class="inline-flex items-center gap-1 rounded-md bg-indigo-50 border border-indigo-200 px-2.5 py-0.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">
                                Lihat Sertifikat ↗
                            </a>
                        @else
                            <span class="text-xs text-slate-400">Belum ada file sertifikat</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 font-bold text-indigo-700">{{ $item->poin_skpi }}</td>
                    <td class="px-4 py-3 space-y-1">
                        <x-label-status :nilai="$item->status" />
                        @if ($item->verifikator)
                            <div class="text-[11px] text-slate-500">Verif: {{ $item->verifikator->nama }}</div>
                        @endif
                        @if ($item->validator)
                            <div class="text-[11px] text-emerald-700">Validasi: {{ $item->validator->nama }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                        @if ($item->status === 'pending')
                            <button
                                type="button"
                                data-item="{{ json_encode(['id' => $item->id_partisipasi, 'id_kegiatan' => $item->id_kegiatan, 'id_lomba' => $item->id_lomba, 'peran' => $item->peran, 'has_file' => (bool) $item->file_sertifikat]) }}"
                                onclick="editPart(JSON.parse(this.dataset.item))"
                                class="rounded-md bg-amber-50 border border-amber-200 px-2.5 py-1 text-xs font-semibold text-amber-800"
                            >
                                Edit
                            </button>
                            <form method="POST" action="{{ route('mahasiswa.partisipasi.destroy', $item->id_partisipasi) }}" class="inline" onsubmit="return confirm('Hapus klaim partisipasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-md bg-rose-50 border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-700">Hapus</button>
                            </form>
                        @else
                            <span class="text-xs text-slate-400">Terkunci</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada pengajuan klaim partisipasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
    function setSumber(s) {
        document.getElementById('part-sumber').value = s;
        const wrapKg = document.getElementById('wrap-part-kegiatan');
        const wrapLb = document.getElementById('wrap-part-lomba');
        const tabKg = document.getElementById('tab-sumber-kegiatan');
        const tabLb = document.getElementById('tab-sumber-lomba');

        const isKg = s === 'kegiatan';
        wrapKg.classList.toggle('hidden', !isKg);
        wrapLb.classList.toggle('hidden', isKg);

        tabKg.className = isKg
            ? 'rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors bg-indigo-600 text-white'
            : 'rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors text-slate-600 hover:text-slate-900';
        tabLb.className = !isKg
            ? 'rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors bg-indigo-600 text-white'
            : 'rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors text-slate-600 hover:text-slate-900';

        document.querySelectorAll('input[name="id_kegiatan"]').forEach((r) => {
            r.required = isKg;
            if (!isKg) r.checked = false;
        });
        document.querySelectorAll('input[name="id_lomba"]').forEach((r) => {
            r.required = !isKg;
            if (isKg) r.checked = false;
        });
    }

    const searchKgInput = document.getElementById('cari-kegiatan-part');
    if (searchKgInput) {
        searchKgInput.addEventListener('input', (e) => {
            const q = e.target.value.trim().toLowerCase();
            document.querySelectorAll('[data-kg-opt]').forEach((el) => {
                el.classList.toggle('hidden', q.length > 0 && !(el.dataset.search || '').includes(q));
            });
        });
    }

    const searchLbInput = document.getElementById('cari-lomba-part');
    if (searchLbInput) {
        searchLbInput.addEventListener('input', (e) => {
            const q = e.target.value.trim().toLowerCase();
            document.querySelectorAll('[data-lb-opt]').forEach((el) => {
                el.classList.toggle('hidden', q.length > 0 && !(el.dataset.search || '').includes(q));
            });
        });
    }

    function editPart(p) {
        document.getElementById('form-partisipasi').action = '/mahasiswa/partisipasi/' + p.id;
        document.getElementById('part-method').value = 'PUT';
        document.getElementById('part-form-title').textContent = 'Edit Klaim #' + p.id;
        document.getElementById('part-submit-btn').textContent = 'Simpan Perubahan';
        document.getElementById('btn-batal-part').classList.remove('hidden');

        setSumber(p.id_kegiatan ? 'kegiatan' : 'lomba');
        if (p.id_kegiatan) {
            document.querySelectorAll('input[name="id_kegiatan"]').forEach((r) => {
                r.checked = Number(r.value) === Number(p.id_kegiatan);
            });
        }
        if (p.id_lomba) {
            document.querySelectorAll('input[name="id_lomba"]').forEach((r) => {
                r.checked = Number(r.value) === Number(p.id_lomba);
            });
        }
        document.getElementById('part-peran').value = p.peran;
        const sertInput = document.getElementById('part-sertifikat');
        sertInput.value = '';
        sertInput.required = !p.has_file;
        document.getElementById('part-sertifikat-note').classList.toggle('hidden', !p.has_file);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetFormPart() {
        document.getElementById('form-partisipasi').action = "{{ route('mahasiswa.partisipasi.store') }}";
        document.getElementById('part-method').value = 'POST';
        document.getElementById('part-form-title').textContent = 'Ajukan Klaim Partisipasi SKPI';
        document.getElementById('part-submit-btn').textContent = 'Kirim Klaim';
        document.getElementById('btn-batal-part').classList.add('hidden');
        document.getElementById('form-partisipasi').reset();
        document.getElementById('part-sertifikat').required = true;
        document.getElementById('part-sertifikat-note').classList.add('hidden');
        setSumber('kegiatan');
    }

    setSumber('kegiatan');
</script>
@endsection
