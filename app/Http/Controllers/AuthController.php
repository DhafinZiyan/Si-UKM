<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\User;
use App\Support\ProdiUpi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'identifier.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $identifier = trim($request->input('identifier'));
        $user = User::where('username', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            return back()
                ->withInput($request->only('identifier'))
                ->withErrors(['identifier' => 'Username/email atau password salah.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/' . $user->role);
    }

    public function showRegister()
    {
        $fakultasProdi = ProdiUpi::FAKULTAS_PRODI;
        return view('auth.register', compact('fakultasProdi'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50', 'unique:user,username'],
            'email' => ['required', 'email', 'max:100', 'regex:/^[^@\s]+@upi\.edu$/i', 'unique:user,email'],
            'nim' => ['required', 'digits:7', 'unique:mahasiswa,nim'],
            'nama' => ['required', 'string', 'max:100'],
            'prodi' => ['required', 'string', 'max:100'],
            'no_telp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'username.unique' => 'Username sudah terdaftar.',
            'email.regex' => 'Registrasi mahasiswa wajib menggunakan email kampus @upi.edu.',
            'email.unique' => 'Email sudah terdaftar.',
            'nim.digits' => 'NIM harus terdiri dari tepat 7 angka.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'username' => trim($validated['username']),
                'email' => strtolower(trim($validated['email'])),
                'password' => Hash::make($validated['password']),
                'role' => 'mahasiswa',
            ]);

            Mahasiswa::create([
                'id_user' => $user->id_user,
                'nim' => trim($validated['nim']),
                'nama' => trim($validated['nama']),
                'prodi' => trim($validated['prodi']),
                'no_telp' => trim($validated['no_telp']),
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('mahasiswa.dashboard')->with('success', 'Registrasi mahasiswa berhasil.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
