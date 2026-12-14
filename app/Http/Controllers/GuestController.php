<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Lomba;
use App\Models\Partisipasi;
use App\Models\Ukm;
use App\Support\ProdiUpi;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');

        $allUkms = Ukm::with('dosen')
            ->withCount([
                'keanggotaans as jumlah_anggota' => fn ($q) => $q->where('status', 'aktif'),
                'kegiatans as jumlah_kegiatan',
            ])
            ->orderBy('id_ukm')
            ->get();

        $categories = collect(['Semua'])->merge($allUkms->pluck('kategori')->unique()->values());

        $ukmList = $allUkms;

        $kegiatanList = Kegiatan::with('ukm')->orderByDesc('tanggal')->get();
        $lombaList = Lomba::with(['pembuat', 'ukms'])->orderBy('tenggat_daftar')->get();

        $stats = [
            'total_ukm' => $allUkms->count(),
            'total_anggota' => $allUkms->sum('jumlah_anggota'),
            'total_kegiatan' => $kegiatanList->count(),
            'total_lomba' => $lombaList->count(),
            'total_partisipasi_valid' => Partisipasi::where('status', 'valid')->count(),
        ];

        return view('guest.index', compact('ukmList', 'categories', 'kategori', 'kegiatanList', 'lombaList', 'stats'));
    }

    public function detailUkm(Request $request, int $id)
    {
        $ukm = Ukm::with(['dosen', 'kegiatans' => fn ($q) => $q->orderByDesc('tanggal'), 'lombas' => fn ($q) => $q->orderBy('tenggat_daftar')])
            ->findOrFail($id);

        $anggota = $ukm->anggotaAktif()->get()->map(function ($k) {
            return [
                'id_keanggotaan' => $k->id_keanggotaan,
                'id_mahasiswa' => $k->id_mahasiswa,
                'jabatan' => $k->jabatan,
                'status' => $k->status,
                'tanggal_daftar' => $k->tanggal_daftar,
                'nim' => $k->mahasiswa->nim,
                'nama' => $k->mahasiswa->nama,
                'prodi' => $k->mahasiswa->prodi,
                'fakultas' => ProdiUpi::getFakultas($k->mahasiswa->prodi),
            ];
        })->values();

        $pengurus = $anggota->filter(fn ($a) => $a['jabatan'] !== 'Anggota Biasa')->values();

        if ($request->wantsJson()) {
            return response()->json([
                'data' => [
                    'id_ukm' => $ukm->id_ukm,
                    'nama_ukm' => $ukm->nama_ukm,
                    'kategori' => $ukm->kategori,
                    'deskripsi' => $ukm->deskripsi,
                    'nama_dosen' => $ukm->dosen->nama,
                    'nip_dosen' => $ukm->dosen->nip,
                    'jumlah_anggota_aktif' => $anggota->count(),
                    'pengurus' => $pengurus,
                    'anggota' => $anggota,
                    'kegiatan' => $ukm->kegiatans,
                    'lomba' => $ukm->lombas,
                ],
            ]);
        }

        return view('guest.ukm-detail', compact('ukm', 'anggota', 'pengurus'));
    }
}
