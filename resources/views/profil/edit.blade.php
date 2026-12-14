@extends('layouts.dashboard')

@section('title', 'Profil Saya | SI-UKM')
@section('page-title', 'Profil Saya')
@section('page-subtitle', 'Kelola informasi akun dan identitas ' . ucfirst($user->role))

@section('sidebar-menu')
    @if ($user->role === 'admin')
        @include('admin._sidebar')
    @elseif ($user->role === 'dosen')
        @include('dosen._sidebar')
    @else
        @include('mahasiswa._sidebar')
    @endif
@endsection

@section('dashboard-content')
@php
    $updateRoute = route($user->role . '.profil.update');
@endphp

<form method="POST" action="{{ $updateRoute }}" class="w-full rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
    @csrf
    @method('PUT')

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-5">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Edit Profil {{ ucfirst($user->role) }}</h2>
            <p class="text-sm text-slate-500 mt-1">Perbarui data pribadi, kontak, atau ubah password akun Anda.</p>
        </div>
        <x-label-status :nilai="$user->role" />
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Username</label>
            <input type="text" name="username" required value="{{ old('username', $user->username) }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-base" />
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                {{ $user->role === 'mahasiswa' ? 'Email Kampus (@upi.edu)' : 'Email' }}
            </label>
            <input
                type="email"
                name="email"
                required
                @if ($user->role === 'mahasiswa') pattern="[^@\s]+@upi\.edu" title="Gunakan email kampus berakhiran @upi.edu" @endif
                value="{{ old('email', $user->email) }}"
                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-base"
            />
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
            <input type="text" name="nama" required value="{{ old('nama', $profile?->nama) }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-base" />
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">No. Telepon / WA</label>
            <input type="text" name="no_telp" required value="{{ old('no_telp', $profile?->no_telp) }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-base" />
        </div>

        @if ($user->role === 'dosen')
            <div class="sm:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">NIP Dosen</label>
                <input type="text" name="nip" required value="{{ old('nip', $user->dosen?->nip) }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-base" />
            </div>
        @endif

        @if ($user->role === 'mahasiswa')
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">NIM (7 angka)</label>
                <input type="text" name="nim" required maxlength="7" minlength="7" pattern="[0-9]{7}" inputmode="numeric" value="{{ old('nim', $user->mahasiswa?->nim) }}" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-base" />
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Fakultas (UPI)</label>
                <select id="profil-fakultas" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base">
                    <option value="">Pilih Fakultas</option>
                    @foreach (array_keys($fakultasProdi) as $fak)
                        <option value="{{ $fak }}" {{ $currentFakultas === $fak ? 'selected' : '' }}>{{ $fak }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Program Studi (UPI)</label>
                <select id="profil-prodi" name="prodi" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base">
                    <option value="">Pilih Prodi</option>
                </select>
            </div>
        @endif

        <div class="{{ $user->role === 'mahasiswa' ? '' : 'sm:col-span-2' }}">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password Baru (opsional)</label>
            <input type="password" name="password" minlength="6" placeholder="Kosongkan jika tidak ingin mengubah password" class="w-full rounded-xl border border-slate-300 px-4 py-3 text-base" />
        </div>
    </div>

    <div class="pt-3 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100">
        <span class="text-sm text-slate-500">Perubahan data akun langsung aktif setelah disimpan.</span>
        <button type="submit" class="rounded-xl bg-indigo-600 hover:bg-indigo-700 px-6 py-3 text-sm sm:text-base font-semibold text-white transition-colors">
            Simpan Perubahan Profil
        </button>
    </div>
</form>

@if ($user->role === 'mahasiswa')
<script>
    (function () {
        const fakultasProdiMap = @json($fakultasProdi);
        const currentProdi = @json(old('prodi', $user->mahasiswa?->prodi ?? ''));
        const selectFak = document.getElementById('profil-fakultas');
        const selectProdi = document.getElementById('profil-prodi');

        function renderProdis(selectedVal = '') {
            const list = fakultasProdiMap[selectFak.value] || [];
            selectProdi.innerHTML = '<option value="">Pilih Prodi</option>';
            list.forEach((p) => {
                const opt = document.createElement('option');
                opt.value = p;
                opt.textContent = p;
                if (p === selectedVal) opt.selected = true;
                selectProdi.appendChild(opt);
            });
            selectProdi.disabled = list.length === 0;
        }

        selectFak.addEventListener('change', () => renderProdis(''));
        renderProdis(currentProdi);
    })();
</script>
@endif
@endsection
