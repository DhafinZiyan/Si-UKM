<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Keanggotaan;
use App\Models\Lomba;
use App\Models\Partisipasi;
use App\Models\Ukm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MahasiswaController extends Controller
{
    public function dashboard()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        $totalPoinSkpi = Partisipasi::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'valid')
            ->sum('poin_skpi');

        $klaimValid = Partisipasi::where('id_mahasiswa', $mahasiswa->id_mahasiswa)->where('status', 'valid')->count();
        $klaimDiverifikasi = Partisipasi::where('id_mahasiswa', $mahasiswa->id_mahasiswa)->where('status', 'diverifikasi')->count();
        $klaimPending = Partisipasi::where('id_mahasiswa', $mahasiswa->id_mahasiswa)->where('status', 'pending')->count();

        $keanggotaan = Keanggotaan::with('ukm.dosen')
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->orderByRaw("FIELD(status, 'aktif', 'pending', 'ditolak')")
            ->get();

        $activeUkmIds = $keanggotaan->where('status', 'aktif')->pluck('id_ukm')->values();

        $jadwalKegiatan = $activeUkmIds->isEmpty()
            ? collect()
            : Kegiatan::with('ukm')->whereIn('id_ukm', $activeUkmIds)->orderByDesc('tanggal')->get();

        $rekomendasiLomba = $activeUkmIds->isEmpty()
            ? collect()
            : Lomba::with(['ukms' => fn ($q) => $q->whereIn('ukm.id_ukm', $activeUkmIds)])
                ->whereHas('ukms', fn ($q) => $q->whereIn('ukm.id_ukm', $activeUkmIds))
                ->orderBy('tenggat_daftar')
                ->get();

        return view('mahasiswa.dashboard', compact(
            'totalPoinSkpi',
            'klaimValid',
            'klaimDiverifikasi',
            'klaimPending',
            'keanggotaan',
            'jadwalKegiatan',
            'rekomendasiLomba'
        ));
    }

    public function ukmIndex()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $myMemberships = Keanggotaan::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->get()
            ->keyBy('id_ukm');

        $ukmList = Ukm::with('dosen')
            ->withCount(['keanggotaans as jumlah_anggota' => fn ($q) => $q->where('status', 'aktif')])
            ->orderBy('id_ukm')
            ->get();

        return view('mahasiswa.ukm', compact('ukmList', 'myMemberships'));
    }

    public function daftarUkm(Request $request)
    {
        $request->validate(['id_ukm' => ['required', 'exists:ukm,id_ukm']]);
        $mahasiswa = Auth::user()->mahasiswa;

        $existing = Keanggotaan::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('id_ukm', $request->input('id_ukm'))
            ->first();

        if ($existing) {
            if ($existing->status === 'ditolak') {
                $existing->update([
                    'status' => 'pending',
                    'jabatan' => 'Anggota Biasa',
                    'tanggal_daftar' => now()->toDateString(),
                    'diproses_oleh' => null,
                ]);
                return back()->with('success', 'Pendaftaran ulang keanggotaan UKM berhasil dikirim (status: pending).');
            }
            return back()->with('error', "Anda sudah terdaftar atau masih menunggu konfirmasi (status: {$existing->status}).");
        }

        Keanggotaan::create([
            'id_mahasiswa' => $mahasiswa->id_mahasiswa,
            'id_ukm' => $request->input('id_ukm'),
            'jabatan' => 'Anggota Biasa',
            'status' => 'pending',
            'tanggal_daftar' => now()->toDateString(),
            'diproses_oleh' => null,
        ]);

        return back()->with('success', 'Pendaftaran keanggotaan UKM berhasil dikirim (status: pending).');
    }

    public function partisipasiIndex()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        $items = Partisipasi::with(['kegiatan.ukm', 'lomba', 'verifikator', 'validator'])
            ->where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->orderByDesc('id_partisipasi')
            ->get();

        $activeUkmIds = Keanggotaan::where('id_mahasiswa', $mahasiswa->id_mahasiswa)
            ->where('status', 'aktif')
            ->pluck('id_ukm');

        $kegiatanOptions = Kegiatan::with('ukm')
            ->whereIn('id_ukm', $activeUkmIds)
            ->orderByDesc('tanggal')
            ->get();

        $lombaOptions = Lomba::orderByDesc('tenggat_daftar')->get();

        return view('mahasiswa.partisipasi', compact('items', 'kegiatanOptions', 'lombaOptions'));
    }

    public function partisipasiStore(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        [$idKegiatan, $idLomba, $peran, $hasil, $filePath] = $this->validatePartisipasi($request);

        Partisipasi::create([
            'id_mahasiswa' => $mahasiswa->id_mahasiswa,
            'id_kegiatan' => $idKegiatan,
            'id_lomba' => $idLomba,
            'peran' => $peran,
            'hasil_capaian' => $hasil,
            'file_sertifikat' => $filePath,
            'poin_skpi' => 0,
            'status' => 'pending',
            'diverifikasi_oleh' => null,
            'divalidasi_oleh' => null,
        ]);

        return back()->with('success', 'Pengajuan klaim partisipasi berhasil dikirim (status: pending).');
    }

    public function partisipasiUpdate(Request $request, int $id)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $item = Partisipasi::findOrFail($id);

        if ($item->id_mahasiswa !== $mahasiswa->id_mahasiswa) {
            return back()->with('error', 'Anda tidak berhak mengubah data milik mahasiswa lain.');
        }
        if ($item->status !== 'pending') {
            return back()->with('error', 'Klaim partisipasi hanya dapat diedit saat status masih pending.');
        }

        [$idKegiatan, $idLomba, $peran, $hasil, $filePath] = $this->validatePartisipasi($request, $item);
        $item->update([
            'id_kegiatan' => $idKegiatan,
            'id_lomba' => $idLomba,
            'peran' => $peran,
            'hasil_capaian' => $hasil,
            'file_sertifikat' => $filePath,
        ]);

        return back()->with('success', 'Klaim partisipasi berhasil diperbarui.');
    }

    public function partisipasiDestroy(int $id)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $item = Partisipasi::findOrFail($id);

        if ($item->id_mahasiswa !== $mahasiswa->id_mahasiswa) {
            return back()->with('error', 'Anda tidak berhak menghapus data milik mahasiswa lain.');
        }
        if ($item->status !== 'pending') {
            return back()->with('error', 'Klaim partisipasi hanya dapat dihapus saat status masih pending.');
        }

        if ($item->file_sertifikat) {
            Storage::disk('public')->delete($item->file_sertifikat);
        }

        $item->delete();
        return back()->with('success', 'Klaim partisipasi berhasil dihapus.');
    }

    public function lihatSertifikat(int $id)
    {
        $item = Partisipasi::with('kegiatan')->findOrFail($id);
        $user = Auth::user();

        $allowed = false;
        if ($user->role === 'admin') {
            $allowed = true;
        } elseif ($user->role === 'mahasiswa' && $user->mahasiswa) {
            $mhs = $user->mahasiswa;
            $managedIds = $mhs->ukmPengurus()->pluck('id_ukm');
            $allowed = $item->id_mahasiswa === $mhs->id_mahasiswa
                || ($item->kegiatan && $managedIds->contains($item->kegiatan->id_ukm))
                || ($item->id_lomba && Keanggotaan::where('id_mahasiswa', $item->id_mahasiswa)
                    ->where('status', 'aktif')
                    ->whereIn('id_ukm', $managedIds)
                    ->exists());
        } elseif ($user->role === 'dosen' && $user->dosen) {
            $ukmIds = Ukm::where('id_dosen', $user->dosen->id_dosen)->pluck('id_ukm');
            $allowed = ($item->kegiatan && $ukmIds->contains($item->kegiatan->id_ukm))
                || ($item->id_lomba && Keanggotaan::where('id_mahasiswa', $item->id_mahasiswa)
                    ->where('status', 'aktif')
                    ->whereIn('id_ukm', $ukmIds)
                    ->exists());
        }

        if (! $allowed) {
            abort(403, 'Anda tidak memiliki akses ke sertifikat ini.');
        }

        if (! $item->file_sertifikat || ! Storage::disk('public')->exists($item->file_sertifikat)) {
            abort(404, 'File sertifikat tidak ditemukan.');
        }

        return response()->file(Storage::disk('public')->path($item->file_sertifikat));
    }

    private function validatePartisipasi(Request $request, ?Partisipasi $existing = null): array
    {
        $sertifikatRule = $existing && $existing->file_sertifikat
            ? ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120']
            : ['required_without:hasil_capaian', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'];

        $request->validate([
            'sumber' => ['required', 'in:kegiatan,lomba'],
            'id_kegiatan' => ['required_if:sumber,kegiatan', 'nullable', 'exists:kegiatan,id_kegiatan'],
            'id_lomba' => ['required_if:sumber,lomba', 'nullable', 'exists:lomba,id_lomba'],
            'peran' => ['required', 'string', 'max:100'],
            'hasil_capaian' => ['nullable', 'string', 'max:150'],
            'sertifikat' => $sertifikatRule,
        ], [
            'sertifikat.required_without' => 'File sertifikat wajib diunggah.',
            'sertifikat.mimes' => 'File sertifikat harus berformat PDF, JPG, JPEG, atau PNG.',
            'sertifikat.max' => 'Ukuran file sertifikat maksimal 5 MB.',
        ]);

        $filePath = $existing?->file_sertifikat;
        $hasil = trim((string) $request->input('hasil_capaian', ''));

        if ($request->hasFile('sertifikat')) {
            if ($filePath) {
                Storage::disk('public')->delete($filePath);
            }
            $file = $request->file('sertifikat');
            $namaAsli = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            $namaFile = ($namaAsli !== '' ? $namaAsli : 'sertifikat') . '-' . now()->format('YmdHis') . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('sertifikat', $namaFile, 'public');
            if ($hasil === '') {
                $hasil = Str::limit($file->getClientOriginalName(), 150, '');
            }
        } elseif ($hasil === '' && $existing) {
            $hasil = $existing->hasil_capaian;
        }

        $sumber = $request->input('sumber');
        return [
            $sumber === 'kegiatan' ? (int) $request->input('id_kegiatan') : null,
            $sumber === 'lomba' ? (int) $request->input('id_lomba') : null,
            trim($request->input('peran')),
            $hasil !== '' ? $hasil : 'Sertifikat Terlampir',
            $filePath,
        ];
    }
}
