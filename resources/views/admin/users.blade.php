@extends('layouts.dashboard')

@section('title', 'Panel Administrator | SI-UKM')
@section('page-title', 'Panel Administrator')
@section('page-subtitle', 'Kelola data pengguna, 12 UKM, dosen pembimbing, dan informasi lomba')
@section('sidebar-menu')
    @include('admin._sidebar')
@endsection

@section('dashboard-content')
{{-- Form Tambah User Baru --}}
<form id="form-user" method="POST" action="{{ route('admin.users.store') }}" class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm space-y-4">
    @csrf

    <div class="flex items-center justify-between">
        <h2 class="text-base font-bold text-slate-900">Tambah User Baru</h2>
    </div>

    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <input id="u-username" type="text" name="username" required placeholder="Username" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" />
        <input id="u-email" type="email" name="email" required placeholder="Email" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" />
        <input id="u-password" type="password" name="password" required placeholder="Password (min 6 char)" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" />
        <select id="u-role" name="role" required onchange="syncCreateRoleFields()" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="">Pilih Role</option>
            <option value="mahasiswa">Mahasiswa</option>
            <option value="dosen">Dosen</option>
            <option value="admin">Admin</option>
        </select>

        <input id="u-nama" type="text" name="nama" required placeholder="Nama Lengkap" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" />
        <input id="u-telp" type="text" name="no_telp" required placeholder="No. Telepon" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" />

        <input id="u-nip" type="text" name="nip" placeholder="NIP Dosen" class="hidden rounded-lg border border-slate-300 px-3 py-2 text-sm" />
        <input id="u-nim" type="text" name="nim" maxlength="7" minlength="7" pattern="[0-9]{7}" inputmode="numeric" placeholder="NIM Mahasiswa (7 angka)" class="hidden rounded-lg border border-slate-300 px-3 py-2 text-sm" />

        <select id="u-fakultas" onchange="syncProdiDropdown('u-fakultas', 'u-prodi', '')" class="hidden rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="">Pilih Fakultas</option>
            @foreach (array_keys($fakultasProdi) as $fak)
                <option value="{{ $fak }}">{{ $fak }}</option>
            @endforeach
        </select>

        <select id="u-prodi" name="prodi" disabled class="hidden rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm disabled:bg-slate-100 disabled:text-slate-400">
            <option value="">Pilih Prodi</option>
        </select>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="rounded-lg bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-sm font-semibold text-white">
            Tambah User
        </button>
    </div>
</form>

{{-- Tabel Data User --}}
<div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            @foreach (['semua', 'admin', 'dosen', 'mahasiswa'] as $r)
                <button
                    type="button"
                    data-role-tab="{{ $r }}"
                    onclick="pilihRoleFilter(@js($r))"
                    class="rounded-lg px-3 py-1.5 text-xs font-semibold capitalize transition-colors {{ $roleFilter === $r ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                >
                    {{ $r }}
                </button>
            @endforeach
        </div>
        <div class="flex items-center gap-2">
            <input
                id="admin-user-search"
                type="search"
                value="{{ $search }}"
                placeholder="Cari username, nama, NIM, NIP, prodi..."
                class="w-full sm:w-72 rounded-lg border border-slate-300 px-3 py-1.5 text-sm"
            />
        </div>
    </div>

    <div class="overflow-x-auto max-h-[520px]">
        <table class="w-full text-left text-sm">
            <thead class="sticky top-0 bg-slate-100 text-xs uppercase text-slate-600">
                <tr>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3">Identitas (NIM/NIP, Fakultas &amp; Prodi)</th>
                    <th class="px-4 py-3">No. Telp</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($users as $u)
                    @php
                        $prof = $u->profile();
                        $mhsProdi = $u->mahasiswa?->prodi ?? '';
                        $mhsFak = $mhsProdi ? \App\Support\ProdiUpi::getFakultas($mhsProdi) : '';
                        $searchText = strtolower(implode(' ', [
                            $u->username,
                            $u->email,
                            $prof?->nama ?? '',
                            $u->dosen?->nip ?? '',
                            $u->mahasiswa?->nim ?? '',
                            $mhsFak,
                            $mhsProdi,
                        ]));
                    @endphp
                    <tr data-user-row data-role="{{ $u->role }}" data-search="{{ $searchText }}" class="hover:bg-slate-50">
                        <td class="px-4 py-2.5">
                            <div class="font-semibold text-slate-900">{{ $u->username }}</div>
                            <div class="text-xs text-slate-500">{{ $u->email }}</div>
                        </td>
                        <td class="px-4 py-2.5 font-medium text-slate-800">{{ $prof?->nama ?? '-' }}</td>
                        <td class="px-4 py-2.5"><x-label-status :nilai="$u->role" /></td>
                        <td class="px-4 py-2.5 text-xs text-slate-600">
                            @if ($u->role === 'dosen')
                                NIP: {{ $u->dosen?->nip }}
                            @elseif ($u->role === 'mahasiswa')
                                NIM: {{ $u->mahasiswa?->nim }} • {{ $mhsFak }} ({{ $mhsProdi }})
                            @else
                                Administrator Sistem
                            @endif
                        </td>
                        <td class="px-4 py-2.5 text-xs text-slate-600">{{ $prof?->no_telp ?? '-' }}</td>
                        <td class="px-4 py-2.5 text-right whitespace-nowrap">
                            @if (auth()->id() === $u->id_user)
                                <span class="text-xs text-slate-400">Akun Aktif</span>
                            @else
                                <form method="POST" action="{{ route('admin.users.destroy', $u->id_user) }}" class="inline" onsubmit="return confirm('Hapus user {{ $u->username }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md bg-rose-50 border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                <tr id="admin-user-empty" class="hidden">
                    <td colspan="6" class="px-4 py-6 text-center text-sm text-slate-500">
                        Tidak ada user yang cocok dengan filter atau pencarian.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<script>
    const fakultasProdiMap = @json($fakultasProdi);
    let activeRoleFilter = @json($roleFilter);
    const adminUserSearch = document.getElementById('admin-user-search');
    const adminUserRows = Array.from(document.querySelectorAll('[data-user-row]'));
    const adminUserEmpty = document.getElementById('admin-user-empty');

    function filterAdminUsers() {
        const q = (adminUserSearch?.value || '').trim().toLowerCase();
        let shown = 0;

        adminUserRows.forEach((row) => {
            const matchRole = activeRoleFilter === 'semua' || row.dataset.role === activeRoleFilter;
            const matchSearch = q === '' || (row.dataset.search || '').includes(q);
            const visible = matchRole && matchSearch;
            row.classList.toggle('hidden', !visible);
            if (visible) shown++;
        });

        if (adminUserEmpty) {
            adminUserEmpty.classList.toggle('hidden', shown > 0);
        }
    }

    function pilihRoleFilter(role) {
        activeRoleFilter = role;
        document.querySelectorAll('[data-role-tab]').forEach((btn) => {
            const isActive = btn.dataset.roleTab === role;
            btn.className = isActive
                ? 'rounded-lg px-3 py-1.5 text-xs font-semibold capitalize transition-colors bg-indigo-600 text-white'
                : 'rounded-lg px-3 py-1.5 text-xs font-semibold capitalize transition-colors bg-slate-100 text-slate-700 hover:bg-slate-200';
        });
        filterAdminUsers();

        try {
            const url = new URL(window.location.href);
            if (role === 'semua') url.searchParams.delete('role');
            else url.searchParams.set('role', role);
            window.history.replaceState(null, '', url.toString());
        } catch (e) {}
    }

    if (adminUserSearch) {
        adminUserSearch.addEventListener('input', filterAdminUsers);
    }

    filterAdminUsers();

    function syncProdiDropdown(fakId, prodiId, selectedProdi) {
        const selectFak = document.getElementById(fakId);
        const selectProdi = document.getElementById(prodiId);
        const list = fakultasProdiMap[selectFak.value] || [];

        selectProdi.innerHTML = '<option value="">Pilih Prodi</option>';
        list.forEach((p) => {
            const opt = document.createElement('option');
            opt.value = p;
            opt.textContent = p;
            if (p === selectedProdi) opt.selected = true;
            selectProdi.appendChild(opt);
        });
        selectProdi.disabled = list.length === 0;
    }

    function syncCreateRoleFields() {
        const role = document.getElementById('u-role').value;
        const nip = document.getElementById('u-nip');
        const nim = document.getElementById('u-nim');
        const fak = document.getElementById('u-fakultas');
        const prodi = document.getElementById('u-prodi');

        nip.classList.toggle('hidden', role !== 'dosen');
        nip.required = role === 'dosen';

        const isMhs = role === 'mahasiswa';
        nim.classList.toggle('hidden', !isMhs);
        nim.required = isMhs;
        fak.classList.toggle('hidden', !isMhs);
        fak.required = isMhs;
        prodi.classList.toggle('hidden', !isMhs);
        prodi.required = isMhs;
    }

    syncCreateRoleFields();
</script>
@endsection
