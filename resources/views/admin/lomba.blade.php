@extends('layouts.dashboard')

@section('title', 'Kelola Lomba | SI-UKM')
@section('page-title', 'Panel Administrator')
@section('page-subtitle', 'Kelola data pengguna, 12 UKM, dosen pembimbing, dan informasi lomba')
@section('sidebar-menu')
    @include('admin._sidebar')
@endsection

@section('dashboard-content')
<form id="form-lomba" method="POST" action="{{ route('admin.lomba.store') }}" class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm space-y-4">
    @csrf
    <input type="hidden" name="_method" id="lomba-method" value="POST" />

    <div class="flex items-center justify-between">
        <h2 id="lomba-form-title" class="text-base font-bold text-slate-900">Tambah Info Lomba & Rekomendasi UKM</h2>
        <button type="button" id="btn-batal-lomba" onclick="resetFormLomba()" class="hidden text-xs font-semibold text-slate-500">Batal Edit</button>
    </div>

    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <input id="lb-nama" type="text" name="nama_lomba" required placeholder="Nama Lomba" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" />
        <input id="lb-penyelenggara" type="text" name="penyelenggara" required placeholder="Penyelenggara" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" />
        <input id="lb-tenggat" type="date" name="tenggat_daftar" required class="rounded-lg border border-slate-300 px-3 py-2 text-sm" />
        <input id="lb-tautan" type="url" name="tautan" required placeholder="https://tautan-lomba.id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" />
    </div>

    <div>
        <div class="text-xs font-semibold text-slate-700 mb-2">Tandai Rekomendasi ke UKM Tertentu (<code>detail_lomba_ukm</code>):</div>
        <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($ukmList as $u)
                <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs cursor-pointer hover:bg-slate-50">
                    <input type="checkbox" name="ukm_ids[]" value="{{ $u->id_ukm }}" class="js-ukm-check rounded text-indigo-600" />
                    <span class="font-medium text-slate-800">{{ $u->nama_ukm }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div class="flex justify-end">
        <button id="lomba-submit-btn" type="submit" class="rounded-lg bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-sm font-semibold text-white">Tambah Lomba</button>
    </div>
</form>

<div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-100 text-xs uppercase text-slate-600">
            <tr>
                <th class="px-4 py-3">Lomba & Penyelenggara</th>
                <th class="px-4 py-3">Tenggat</th>
                <th class="px-4 py-3">Rekomendasi UKM</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($lombaList as $lb)
                @php $ukmIds = $lb->ukms->pluck('id_ukm')->values(); @endphp
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <div class="font-semibold text-slate-900">{{ $lb->nama_lomba }}</div>
                        <div class="text-xs text-slate-500">{{ $lb->penyelenggara }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs font-mono">{{ $lb->tenggat_daftar }}</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-1">
                            @forelse ($lb->ukms as $u)
                                <span class="rounded bg-teal-50 border border-teal-200 px-2 py-0.5 text-[11px] font-medium text-teal-800">{{ $u->nama_ukm }}</span>
                            @empty
                                <span class="text-xs text-slate-400">Umum (tanpa tag UKM)</span>
                            @endforelse
                        </div>
                    </td>
                    <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                        <button
                            type="button"
                            data-item="{{ json_encode(['id' => $lb->id_lomba, 'nama_lomba' => $lb->nama_lomba, 'penyelenggara' => $lb->penyelenggara, 'tenggat_daftar' => $lb->tenggat_daftar, 'tautan' => $lb->tautan, 'ukm_ids' => $ukmIds]) }}"
                            onclick="editLomba(JSON.parse(this.dataset.item))"
                            class="rounded-md bg-amber-50 border border-amber-200 px-2.5 py-1 text-xs font-semibold text-amber-800"
                        >
                            Edit
                        </button>
                        <form method="POST" action="{{ route('admin.lomba.destroy', $lb->id_lomba) }}" class="inline" onsubmit="return confirm('Hapus info lomba {{ $lb->nama_lomba }}?')">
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
    function editLomba(lb) {
        document.getElementById('form-lomba').action = '/admin/lomba/' + lb.id;
        document.getElementById('lomba-method').value = 'PUT';
        document.getElementById('lomba-form-title').textContent = 'Edit Info Lomba #' + lb.id;
        document.getElementById('lomba-submit-btn').textContent = 'Simpan Perubahan';
        document.getElementById('btn-batal-lomba').classList.remove('hidden');

        document.getElementById('lb-nama').value = lb.nama_lomba;
        document.getElementById('lb-penyelenggara').value = lb.penyelenggara;
        document.getElementById('lb-tenggat').value = lb.tenggat_daftar;
        document.getElementById('lb-tautan').value = lb.tautan;

        document.querySelectorAll('.js-ukm-check').forEach((cb) => {
            cb.checked = lb.ukm_ids.includes(Number(cb.value));
        });
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetFormLomba() {
        document.getElementById('form-lomba').action = "{{ route('admin.lomba.store') }}";
        document.getElementById('lomba-method').value = 'POST';
        document.getElementById('lomba-form-title').textContent = 'Tambah Info Lomba & Rekomendasi UKM';
        document.getElementById('lomba-submit-btn').textContent = 'Tambah Lomba';
        document.getElementById('btn-batal-lomba').classList.add('hidden');
        document.getElementById('form-lomba').reset();
    }
</script>
@endsection
