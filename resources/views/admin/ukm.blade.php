@extends('layouts.dashboard')

@section('title', 'Kelola UKM | SI-UKM')
@section('page-title', 'Panel Administrator')
@section('page-subtitle', 'Kelola data pengguna, 12 UKM, dosen pembimbing, dan informasi lomba')
@section('sidebar-menu')
    @include('admin._sidebar')
@endsection

@section('dashboard-content')
<form id="form-ukm" method="POST" action="{{ route('admin.ukm.store') }}" class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm space-y-4">
    @csrf
    <input type="hidden" name="_method" id="ukm-method" value="POST" />

    <div class="flex items-center justify-between">
        <h2 id="ukm-form-title" class="text-base font-bold text-slate-900">Tambah UKM Baru</h2>
        <button type="button" id="btn-batal-ukm" onclick="resetFormUkm()" class="hidden text-xs font-semibold text-slate-500">Batal Edit</button>
    </div>

    <div class="grid gap-3 sm:grid-cols-2">
        <input id="ukm-nama" type="text" name="nama_ukm" required placeholder="Nama UKM" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" />
        <input id="ukm-kategori" type="text" name="kategori" required placeholder="Kategori (Olahraga, Seni & Budaya, dll)" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" />
    </div>

    {{-- Pilihan Dosen Pembimbing (Kartu Radio, bukan dropdown) --}}
    <div class="space-y-2">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <label class="text-xs font-semibold text-slate-700">Pilih Dosen Pembimbing</label>
            <input
                id="cari-dosen-ukm"
                type="text"
                placeholder="Cari nama atau NIP dosen..."
                class="w-full sm:w-64 rounded-lg border border-slate-300 px-3 py-1.5 text-xs"
            />
        </div>
        <div id="list-dosen-ukm" class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3 max-h-48 overflow-y-auto p-0.5">
            @foreach ($dosenList as $d)
                <label
                    data-dosen-card
                    data-search="{{ strtolower($d->nama . ' ' . $d->nip) }}"
                    class="flex items-start gap-2.5 rounded-xl border border-slate-200 p-2.5 text-xs cursor-pointer hover:bg-slate-50 has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-50 transition-colors"
                >
                    <input
                        type="radio"
                        name="id_dosen"
                        value="{{ $d->id_dosen }}"
                        required
                        class="mt-0.5 text-indigo-600 focus:ring-indigo-500"
                    />
                    <span class="min-w-0">
                        <span class="block font-semibold text-slate-900 truncate">{{ $d->nama }}</span>
                        <span class="block text-[11px] text-slate-500 font-mono">NIP: {{ $d->nip }}</span>
                    </span>
                </label>
            @endforeach
        </div>
    </div>

    <textarea id="ukm-deskripsi" name="deskripsi" required rows="2" placeholder="Deskripsi singkat UKM" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>

    <div class="flex justify-end">
        <button id="ukm-submit-btn" type="submit" class="rounded-lg bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-sm font-semibold text-white">Tambah UKM</button>
    </div>
</form>

<div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-100 text-xs uppercase text-slate-600">
            <tr>
                <th class="px-4 py-3">Nama UKM</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Dosen Pembimbing</th>
                <th class="px-4 py-3">Anggota Aktif</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($ukmList as $u)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <div class="font-semibold text-slate-900">{{ $u->nama_ukm }}</div>
                        <div class="text-xs text-slate-500 line-clamp-1">{{ $u->deskripsi }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs font-medium text-indigo-700">{{ $u->kategori }}</td>
                    <td class="px-4 py-3 text-xs text-slate-700">{{ $u->dosen->nama }}</td>
                    <td class="px-4 py-3 text-xs font-semibold text-slate-700">{{ $u->jumlah_anggota }} orang</td>
                    <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                        <button type="button" data-item="{{ json_encode($u) }}" onclick="editUkm(JSON.parse(this.dataset.item))" class="rounded-md bg-amber-50 border border-amber-200 px-2.5 py-1 text-xs font-semibold text-amber-800">Edit</button>
                        <form method="POST" action="{{ route('admin.ukm.destroy', $u->id_ukm) }}" class="inline" onsubmit="return confirm('Hapus UKM {{ $u->nama_ukm }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-md bg-rose-50 border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-700">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    const searchDosenInput = document.getElementById('cari-dosen-ukm');
    if (searchDosenInput) {
        searchDosenInput.addEventListener('input', (e) => {
            const q = e.target.value.trim().toLowerCase();
            document.querySelectorAll('[data-dosen-card]').forEach((card) => {
                card.classList.toggle('hidden', q.length > 0 && !(card.dataset.search || '').includes(q));
            });
        });
    }

    function editUkm(u) {
        document.getElementById('form-ukm').action = '/admin/ukm/' + u.id_ukm;
        document.getElementById('ukm-method').value = 'PUT';
        document.getElementById('ukm-form-title').textContent = 'Edit UKM #' + u.id_ukm;
        document.getElementById('ukm-submit-btn').textContent = 'Simpan Perubahan';
        document.getElementById('btn-batal-ukm').classList.remove('hidden');

        document.getElementById('ukm-nama').value = u.nama_ukm;
        document.getElementById('ukm-kategori').value = u.kategori;
        document.querySelectorAll('input[name="id_dosen"]').forEach((r) => {
            r.checked = Number(r.value) === Number(u.id_dosen);
        });
        document.getElementById('ukm-deskripsi').value = u.deskripsi;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetFormUkm() {
        document.getElementById('form-ukm').action = "{{ route('admin.ukm.store') }}";
        document.getElementById('ukm-method').value = 'POST';
        document.getElementById('ukm-form-title').textContent = 'Tambah UKM Baru';
        document.getElementById('ukm-submit-btn').textContent = 'Tambah UKM';
        document.getElementById('btn-batal-ukm').classList.add('hidden');
        document.getElementById('form-ukm').reset();
        if (searchDosenInput) {
            searchDosenInput.value = '';
            document.querySelectorAll('[data-dosen-card]').forEach((c) => c.classList.remove('hidden'));
        }
    }
</script>
@endsection
