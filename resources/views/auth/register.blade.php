@extends('layouts.app')

@section('title', 'Registrasi Mahasiswa | SI-UKM UPI')

@section('content')
<div class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
    <div class="w-full max-w-lg rounded-2xl bg-white border border-slate-200 p-7 shadow-sm">
        <div class="flex items-center justify-between gap-2">
            <a href="{{ route('guest.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                ← Kembali ke Beranda Guest
            </a>
            <x-tombol-tema />
        </div>
        <h1 class="text-2xl font-bold text-slate-900 mt-2">Registrasi Mahasiswa</h1>
        <p class="text-sm text-slate-500 mb-5">
            Buat akun mahasiswa baru untuk mendaftar UKM dan mengajukan poin SKPI.
        </p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 p-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}" class="grid gap-4 sm:grid-cols-2">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Username</label>
                <input type="text" name="username" required value="{{ old('username') }}" placeholder="Contoh: rizky2026" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email Kampus (@upi.edu)</label>
                <input type="email" name="email" required pattern="[^@\s]+@upi\.edu" title="Gunakan email kampus berakhiran @upi.edu" value="{{ old('email') }}" placeholder="nama@upi.edu" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">NIM (7 angka)</label>
                <input type="text" name="nim" required maxlength="7" minlength="7" pattern="[0-9]{7}" inputmode="numeric" value="{{ old('nim') }}" placeholder="Contoh: 2601001" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama" required value="{{ old('nama') }}" placeholder="Nama sesuai KTM" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Fakultas (UPI)</label>
                <select id="reg-fakultas" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                    <option value="">Pilih Fakultas</option>
                    @foreach (array_keys($fakultasProdi) as $fak)
                        <option value="{{ $fak }}">{{ $fak }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Program Studi (UPI)</label>
                <select id="reg-prodi" name="prodi" required disabled class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm disabled:bg-slate-100 disabled:text-slate-400">
                    <option value="">Pilih Prodi</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">No. Telepon / WA</label>
                <input type="text" name="no_telp" required value="{{ old('no_telp') }}" placeholder="08xxxxxxxxxx" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" />
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Password (minimal 6 karakter)</label>
                <input type="password" name="password" required minlength="6" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" />
            </div>

            <div class="sm:col-span-2 pt-2">
                <button type="submit" class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-700 py-2.5 text-sm font-semibold text-white">
                    Daftar Akun
                </button>
            </div>
        </form>

        <p class="mt-4 text-center text-sm text-slate-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:underline">Login di sini</a>
        </p>
    </div>
</div>

<script>
    const fakultasProdiMap = @json($fakultasProdi);
    const selectFak = document.getElementById('reg-fakultas');
    const selectProdi = document.getElementById('reg-prodi');

    selectFak.addEventListener('change', () => {
        const list = fakultasProdiMap[selectFak.value] || [];
        selectProdi.innerHTML = '<option value="">Pilih Prodi</option>';
        list.forEach((p) => {
            const opt = document.createElement('option');
            opt.value = p;
            opt.textContent = p;
            selectProdi.appendChild(opt);
        });
        selectProdi.disabled = list.length === 0;
    });
</script>
@endsection
