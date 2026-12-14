<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Dosen;
use App\Models\Lomba;
use App\Models\Mahasiswa;
use App\Models\Ukm;
use App\Models\User;
use App\Support\ProdiUpi;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function usersIndex(Request $request)
    {
        $roleFilter = $request->query('role', 'semua');
        $search = trim((string) $request->query('q', ''));

        $users = User::with(['admin', 'dosen', 'mahasiswa'])
            ->orderByRaw("FIELD(role, 'admin', 'dosen', 'mahasiswa')")
            ->orderBy('id_user')
            ->get();

        $prodiList = ProdiUpi::allProdis();
        $fakultasProdi = ProdiUpi::FAKULTAS_PRODI;
        return view('admin.users', compact('users', 'roleFilter', 'search', 'prodiList', 'fakultasProdi'));
    }

    public function usersStore(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50', 'unique:user,username'],
            'email' => ['required', 'email', 'max:100', 'unique:user,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in(['admin', 'dosen', 'mahasiswa'])],
            'nama' => ['required', 'string', 'max:100'],
            'no_telp' => ['required', 'string', 'max:20'],
            'nip' => ['required_if:role,dosen', 'nullable', 'string', 'max:30', 'unique:dosen,nip'],
            'nim' => ['required_if:role,mahasiswa', 'nullable', 'digits:7', 'unique:mahasiswa,nim'],
            'prodi' => ['required_if:role,mahasiswa', 'nullable', 'string', 'max:100'],
        ], [
            'nim.digits' => 'NIM harus terdiri dari tepat 7 angka.',
            'nim.unique' => 'NIM sudah terdaftar.',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'username' => trim($validated['username']),
                'email' => strtolower(trim($validated['email'])),
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);
            $this->upsertProfile($user, $validated);
        });

        return back()->with('success', 'User baru berhasil ditambahkan.');
    }

    public function usersDestroy(int $id)
    {
        if ($id === Auth::id()) {
            return back()->with('error', 'Tidak dapat menghapus akun admin yang sedang login.');
        }

        $user = User::findOrFail($id);
        try {
            $user->delete();
        } catch (QueryException) {
            return back()->with('error', 'Dosen ini masih membimbing UKM. Pindahkan pembimbing UKM terlebih dahulu sebelum menghapus.');
        }

        return back()->with('success', "User {$user->username} berhasil dihapus.");
    }

    private function upsertProfile(User $user, array $data): void
    {
        if ($data['role'] === 'admin') {
            Admin::updateOrCreate(
                ['id_user' => $user->id_user],
                ['nama' => trim($data['nama']), 'no_telp' => trim($data['no_telp'])]
            );
        } elseif ($data['role'] === 'dosen') {
            Dosen::updateOrCreate(
                ['id_user' => $user->id_user],
                ['nip' => trim($data['nip']), 'nama' => trim($data['nama']), 'no_telp' => trim($data['no_telp'])]
            );
        } elseif ($data['role'] === 'mahasiswa') {
            Mahasiswa::updateOrCreate(
                ['id_user' => $user->id_user],
                [
                    'nim' => trim($data['nim']),
                    'nama' => trim($data['nama']),
                    'prodi' => trim($data['prodi']),
                    'no_telp' => trim($data['no_telp']),
                ]
            );
        }
    }

    // --- CRUD UKM ---
    public function ukmIndex()
    {
        $ukmList = Ukm::with('dosen')
            ->withCount(['keanggotaans as jumlah_anggota' => fn ($q) => $q->where('status', 'aktif')])
            ->orderBy('id_ukm')
            ->get();
        $dosenList = Dosen::orderBy('nama')->get();

        return view('admin.ukm', compact('ukmList', 'dosenList'));
    }

    public function ukmStore(Request $request)
    {
        $validated = $request->validate([
            'id_dosen' => ['required', 'exists:dosen,id_dosen'],
            'nama_ukm' => ['required', 'string', 'max:100', 'unique:ukm,nama_ukm'],
            'kategori' => ['required', 'string', 'max:50'],
            'deskripsi' => ['required', 'string'],
        ]);

        Ukm::create($validated);
        return back()->with('success', 'UKM baru berhasil ditambahkan.');
    }

    public function ukmUpdate(Request $request, int $id)
    {
        $ukm = Ukm::findOrFail($id);
        $validated = $request->validate([
            'id_dosen' => ['required', 'exists:dosen,id_dosen'],
            'nama_ukm' => ['required', 'string', 'max:100', Rule::unique('ukm', 'nama_ukm')->ignore($ukm->id_ukm, 'id_ukm')],
            'kategori' => ['required', 'string', 'max:50'],
            'deskripsi' => ['required', 'string'],
        ]);

        $ukm->update($validated);
        return back()->with('success', 'Data UKM berhasil diperbarui.');
    }

    public function ukmDestroy(int $id)
    {
        $ukm = Ukm::findOrFail($id);
        $ukm->delete();
        return back()->with('success', "UKM {$ukm->nama_ukm} berhasil dihapus.");
    }

    // --- CRUD LOMBA & REKOMENDASI UKM ---
    public function lombaIndex()
    {
        $lombaList = Lomba::with(['pembuat', 'ukms'])->orderBy('tenggat_daftar')->get();
        $ukmList = Ukm::orderBy('id_ukm')->get();

        return view('admin.lomba', compact('lombaList', 'ukmList'));
    }

    public function lombaStore(Request $request)
    {
        $validated = $request->validate([
            'nama_lomba' => ['required', 'string', 'max:150'],
            'penyelenggara' => ['required', 'string', 'max:150'],
            'tenggat_daftar' => ['required', 'date'],
            'tautan' => ['required', 'url', 'max:255'],
            'ukm_ids' => ['nullable', 'array'],
            'ukm_ids.*' => ['integer', 'exists:ukm,id_ukm'],
        ]);

        DB::transaction(function () use ($validated) {
            $lomba = Lomba::create([
                'id_user' => Auth::id(),
                'nama_lomba' => $validated['nama_lomba'],
                'penyelenggara' => $validated['penyelenggara'],
                'tenggat_daftar' => $validated['tenggat_daftar'],
                'tautan' => $validated['tautan'],
            ]);
            $lomba->ukms()->sync($validated['ukm_ids'] ?? []);
        });

        return back()->with('success', 'Info lomba dan rekomendasi UKM berhasil ditambahkan.');
    }

    public function lombaUpdate(Request $request, int $id)
    {
        $lomba = Lomba::findOrFail($id);
        $validated = $request->validate([
            'nama_lomba' => ['required', 'string', 'max:150'],
            'penyelenggara' => ['required', 'string', 'max:150'],
            'tenggat_daftar' => ['required', 'date'],
            'tautan' => ['required', 'url', 'max:255'],
            'ukm_ids' => ['nullable', 'array'],
            'ukm_ids.*' => ['integer', 'exists:ukm,id_ukm'],
        ]);

        DB::transaction(function () use ($lomba, $validated) {
            $lomba->update([
                'nama_lomba' => $validated['nama_lomba'],
                'penyelenggara' => $validated['penyelenggara'],
                'tenggat_daftar' => $validated['tenggat_daftar'],
                'tautan' => $validated['tautan'],
            ]);
            $lomba->ukms()->sync($validated['ukm_ids'] ?? []);
        });

        return back()->with('success', 'Info lomba dan rekomendasi UKM berhasil diperbarui.');
    }

    public function lombaDestroy(int $id)
    {
        Lomba::findOrFail($id)->delete();
        return back()->with('success', 'Info lomba berhasil dihapus.');
    }
}
