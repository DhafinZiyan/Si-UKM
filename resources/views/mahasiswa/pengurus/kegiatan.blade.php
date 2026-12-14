@extends('layouts.dashboard')

@section('title', 'Kelola Kegiatan UKM — SI-UKM')
@section('page-title', 'Kelola Jadwal Kegiatan UKM')
@section('page-subtitle', 'Tambah, ubah, dan hapus agenda kegiatan UKM yang Anda kelola')
@section('sidebar-menu')
    @include('mahasiswa._sidebar')
@endsection

@section('dashboard-content')
<form id="form-kegiatan" method="POST" action="{{ route('mahasiswa.pengurus.kegiatan.store') }}" class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm space-y-4">
    @csrf
    <input type="hidden" name="_method" id="kg-method" value="POST" />

    <div class="flex items-center justify-between">
        <h2 id="kg-form-title" class="text-base font-bold text-slate-900">Tambah Jadwal Kegiatan UKM</h2>
        <button type="button" id="btn-batal-kg" onclick="resetFormKg()" class="hidden text-xs font-semibold text-slate-500">Batal Edit</button>
    </div>

    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <select id="kg-ukm" name="id_ukm" required class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            @foreach ($ukmPengurus as $up)
                <option value="{{ $up->id_ukm }}">{{ $up->ukm->nama_ukm }}</option>
            @endforeach
        </select>
        <input id="kg-nama" type="text" name="nama_kegiatan" required placeholder="Nama Kegiatan" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" />
        <input id="kg-tanggal" type="date" name="tanggal" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm" />
        <input id="kg-lokasi" type="text" name="lokasi" required placeholder="Lokasi Kegiatan" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" />
    </div>

    <textarea id="kg-deskripsi" name="deskripsi" required rows="2" placeholder="Deskripsi kegiatan" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>

    <div class="flex justify-end">
        <button id="kg-submit-btn" type="submit" class="rounded-lg bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-sm font-semibold text-white">Tambah Kegiatan</button>
    </div>
</form>

<div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-100 text-xs uppercase text-slate-600">
            <tr>
                <th class="px-4 py-3">Kegiatan</th>
                <th class="px-4 py-3">UKM</th>
                <th class="px-4 py-3">Tanggal & Lokasi</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($items as $kg)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <div class="font-semibold text-slate-900">{{ $kg->nama_kegiatan }}</div>
                        <div class="text-xs text-slate-500">{{ $kg->deskripsi }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs font-medium text-indigo-700">{{ $kg->ukm->nama_ukm }}</td>
                    <td class="px-4 py-3 text-xs text-slate-600">
                        <div class="font-mono">{{ $kg->tanggal }}</div>
                        <div>{{ $kg->lokasi }}</div>
                    </td>
                    <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                        <button type="button" data-item="{{ json_encode($kg) }}" onclick="editKg(JSON.parse(this.dataset.item))" class="rounded-md bg-amber-50 border border-amber-200 px-2.5 py-1 text-xs font-semibold text-amber-800">Edit</button>
                        <form method="POST" action="{{ route('mahasiswa.pengurus.kegiatan.destroy', $kg->id_kegiatan) }}" class="inline" onsubmit="return confirm('Hapus kegiatan {{ $kg->nama_kegiatan }}?')">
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
    function editKg(kg) {
        document.getElementById('form-kegiatan').action = '/mahasiswa/pengurus/kegiatan/' + kg.id_kegiatan;
        document.getElementById('kg-method').value = 'PUT';
        document.getElementById('kg-form-title').textContent = 'Edit Kegiatan #' + kg.id_kegiatan;
        document.getElementById('kg-submit-btn').textContent = 'Simpan Perubahan';
        document.getElementById('btn-batal-kg').classList.remove('hidden');

        document.getElementById('kg-ukm').value = kg.id_ukm;
        document.getElementById('kg-nama').value = kg.nama_kegiatan;
        document.getElementById('kg-tanggal').value = kg.tanggal;
        document.getElementById('kg-lokasi').value = kg.lokasi;
        document.getElementById('kg-deskripsi').value = kg.deskripsi;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetFormKg() {
        document.getElementById('form-kegiatan').action = "{{ route('mahasiswa.pengurus.kegiatan.store') }}";
        document.getElementById('kg-method').value = 'POST';
        document.getElementById('kg-form-title').textContent = 'Tambah Jadwal Kegiatan UKM';
        document.getElementById('kg-submit-btn').textContent = 'Tambah Kegiatan';
        document.getElementById('btn-batal-kg').classList.add('hidden');
        document.getElementById('form-kegiatan').reset();
    }
</script>
@endsection
