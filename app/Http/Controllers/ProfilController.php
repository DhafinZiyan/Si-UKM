<?php

namespace App\Http\Controllers;

use App\Support\ProdiUpi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit()
    {
        $user = Auth::user()->load(['admin', 'dosen', 'mahasiswa']);
        $profile = $user->profile();
        $fakultasProdi = ProdiUpi::FAKULTAS_PRODI;
        $currentFakultas = $user->role === 'mahasiswa'
            ? ProdiUpi::getFakultas($user->mahasiswa?->prodi)
            : '';

        return view('profil.edit', compact('user', 'profile', 'fakultasProdi', 'currentFakultas'));
    }

    public function update(Request $request)
    {
        $user = Auth::user()->load(['admin', 'dosen', 'mahasiswa']);

        $rules = [
            'username' => ['required', 'string', 'max:50', Rule::unique('user', 'username')->ignore($user->id_user, 'id_user')],
            'email' => ['required', 'email', 'max:100', Rule::unique('user', 'email')->ignore($user->id_user, 'id_user')],
            'nama' => ['required', 'string', 'max:100'],
            'no_telp' => ['required', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:6'],
        ];

        if ($user->role === 'dosen') {
            $rules['nip'] = ['required', 'string', 'max:30', Rule::unique('dosen', 'nip')->ignore($user->dosen?->id_dosen, 'id_dosen')];
        }

        if ($user->role === 'mahasiswa') {
            $rules['email'] = ['required', 'email', 'max:100', 'regex:/^[^@\s]+@upi\.edu$/i', Rule::unique('user', 'email')->ignore($user->id_user, 'id_user')];
            $rules['nim'] = ['required', 'digits:7', Rule::unique('mahasiswa', 'nim')->ignore($user->mahasiswa?->id_mahasiswa, 'id_mahasiswa')];
            $rules['prodi'] = ['required', 'string', 'max:100', Rule::in(ProdiUpi::allProdis())];
        }

        $validated = $request->validate($rules, [
            'username.unique' => 'Username sudah digunakan.',
            'email.regex' => 'Email mahasiswa wajib menggunakan domain @upi.edu.',
            'email.unique' => 'Email sudah digunakan.',
            'nim.digits' => 'NIM harus terdiri dari tepat 7 angka.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'nip.unique' => 'NIP sudah terdaftar.',
            'password.min' => 'Password baru minimal 6 karakter.',
        ]);

        DB::transaction(function () use ($user, $validated) {
            $user->username = trim($validated['username']);
            $user->email = strtolower(trim($validated['email']));
            if (! empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }
            $user->save();

            if ($user->role === 'admin' && $user->admin) {
                $user->admin->update([
                    'nama' => trim($validated['nama']),
                    'no_telp' => trim($validated['no_telp']),
                ]);
            } elseif ($user->role === 'dosen' && $user->dosen) {
                $user->dosen->update([
                    'nip' => trim($validated['nip']),
                    'nama' => trim($validated['nama']),
                    'no_telp' => trim($validated['no_telp']),
                ]);
            } elseif ($user->role === 'mahasiswa' && $user->mahasiswa) {
                $user->mahasiswa->update([
                    'nim' => trim($validated['nim']),
                    'nama' => trim($validated['nama']),
                    'prodi' => trim($validated['prodi']),
                    'no_telp' => trim($validated['no_telp']),
                ]);
            }
        });

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
