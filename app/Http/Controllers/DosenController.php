<?php

namespace App\Http\Controllers;

use App\Models\Keanggotaan;
use App\Models\Partisipasi;
use App\Models\Ukm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DosenController extends Controller
{
    public function ukmIndex()
    {
        $dosen = Auth::user()->dosen;
        $ukmList = Ukm::with(['anggotaAktif.mahasiswa'])
            ->where('id_dosen', $dosen->id_dosen)
            ->orderBy('id_ukm')
            ->get();

        return view('dosen.ukm', compact('ukmList'));
    }

    public function validasiIndex()
    {
        $dosen = Auth::user()->dosen;
        $ukmIds = Ukm::where('id_dosen', $dosen->id_dosen)->pluck('id_ukm');

        $items = $ukmIds->isEmpty()
            ? collect()
            : Partisipasi::with(['mahasiswa', 'kegiatan.ukm', 'lomba', 'verifikator', 'validator'])
                ->where(function ($q) use ($ukmIds) {
                    $q->whereHas('kegiatan', fn ($kq) => $kq->whereIn('id_ukm', $ukmIds))
                        ->orWhere(function ($lq) use ($ukmIds) {
                            $lq->whereNotNull('id_lomba')
                                ->whereHas('mahasiswa.keanggotaans', fn ($mq) => $mq->where('status', 'aktif')->whereIn('id_ukm', $ukmIds));
                        });
                })
                ->orderByRaw("FIELD(status, 'diverifikasi', 'pending', 'valid')")
                ->orderByDesc('id_partisipasi')
                ->get();

        return view('dosen.validasi', compact('items'));
    }

    public function validasiApprove(Request $request, int $id)
    {
        $dosen = Auth::user()->dosen;
        $ukmIds = Ukm::where('id_dosen', $dosen->id_dosen)->pluck('id_ukm');
        $item = Partisipasi::with('kegiatan')->findOrFail($id);

        $validated = $request->validate([
            'poin_skpi' => ['required', 'integer', 'min:1', 'max:100'],
        ], [
            'poin_skpi.min' => 'Poin SKPI harus lebih dari 0.',
        ]);

        $authorized = ($item->kegiatan && $ukmIds->contains($item->kegiatan->id_ukm))
            || ($item->id_lomba && Keanggotaan::where('id_mahasiswa', $item->id_mahasiswa)
                ->where('status', 'aktif')
                ->whereIn('id_ukm', $ukmIds)
                ->exists());

        if (! $authorized) {
            return back()->with('error', 'Partisipasi ini bukan dari UKM bimbingan Anda.');
        }
        if ($item->status !== 'diverifikasi') {
            return back()->with('error', 'Hanya klaim berstatus diverifikasi yang dapat divalidasi.');
        }

        $item->update([
            'status' => 'valid',
            'poin_skpi' => (int) $validated['poin_skpi'],
            'divalidasi_oleh' => $dosen->id_dosen,
        ]);

        return back()->with('success', "Validasi akhir berhasil. {$validated['poin_skpi']} poin SKPI telah disahkan.");
    }
}
