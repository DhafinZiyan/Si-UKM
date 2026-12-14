@extends('layouts.app')

@section('title', 'Login — SI-UKM UPI')

@section('content')
<div class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md space-y-5">
        <div class="rounded-2xl bg-white border border-slate-200 p-7 shadow-sm">
            <div class="mb-6">
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('guest.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">
                        Kembali ke Beranda
                    </a>
                    <x-tombol-tema />
                </div>
                <h1 class="text-2xl font-bold text-slate-900 mt-2">Login SI-UKM</h1>
                <p class="text-sm text-slate-500">
                    Masuk sebagai Admin, Dosen Pembimbing, atau Mahasiswa / Pengurus UKM.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-rose-50 border border-rose-200 p-3 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Username atau Email</label>
                    <input
                        id="login-identifier"
                        type="text"
                        name="identifier"
                        required
                        value="{{ old('identifier') }}"
                        placeholder="Contoh: admin / siti.aminah / aditya.pratama"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input
                        id="login-password"
                        type="password"
                        name="password"
                        required
                        placeholder="Masukkan password"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    />
                </div>

                <button type="submit" class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-700 py-2.5 text-sm font-semibold text-white transition-colors">
                    Masuk
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-slate-600">
                Mahasiswa baru belum punya akun?
                <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:underline">Register di sini</a>
            </p>
        </div>

        <div class="rounded-xl bg-white border border-slate-200 p-4 text-xs text-slate-600 space-y-2">
            <div class="font-bold text-slate-800">Akun Dummy Testing Localhost (password semua: 123456):</div>
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="isiDemo('admin')" class="rounded-md bg-indigo-50 border border-indigo-200 px-2.5 py-1 font-medium text-indigo-700 hover:bg-indigo-100">Admin (admin)</button>
                <button type="button" onclick="isiDemo('siti.aminah')" class="rounded-md bg-teal-50 border border-teal-200 px-2.5 py-1 font-medium text-teal-700 hover:bg-teal-100">Dosen (siti.aminah)</button>
                <button type="button" onclick="isiDemo('aditya.pratama')" class="rounded-md bg-sky-50 border border-sky-200 px-2.5 py-1 font-medium text-sky-700 hover:bg-sky-100">Ketua UKM (aditya.pratama)</button>
                <button type="button" onclick="isiDemo('raka.nugroho')" class="rounded-md bg-slate-100 border border-slate-200 px-2.5 py-1 font-medium text-slate-700 hover:bg-slate-200">Mahasiswa Biasa (raka.nugroho)</button>
            </div>
        </div>
    </div>
</div>

<script>
    function isiDemo(username) {
        document.getElementById('login-identifier').value = username;
        document.getElementById('login-password').value = '123456';
    }
</script>
@endsection
