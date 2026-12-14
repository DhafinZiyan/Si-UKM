<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Keanggotaan;
use App\Models\Partisipasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengurusController extends Controller
{
    private function managedUkm()
    {
        return Auth::user()->mahasiswa->ukmPengurus();
    }

    public function keanggotaanIndex(Request $request)
    {
        $ukmPengurus = $this->managedUkm();
        $managedIds = $ukmPengurus->pluck('id_ukm');
        $filterUkm = $request->query('id_ukm', 'semua');

        $query = Keanggotaan::with(['mahasiswa', 'ukm', 'pemroses'])
            ->whereIn('id_ukm', $managedIds);

        if ($filterUkm !== 'semua') {
            $query->where('id_ukm', (int) $filterUkm);
        }

        $rows = $query
            ->orderByRaw("FIELD(status, 'pending', 'aktif', 'ditolak')")
            ->orderBy('id_ukm')
            ->get();

        $jabatanOptions = [
            'Ketua Umum',
            'Wakil Ketua',
            'Sekretaris',
            'Bendahara',
            'Koordinator Divisi Acara',
            'Koordinator Divisi Humas',
            'Koordinator Divisi Kaderisasi',
            'Anggota Biasa',
        ];

        return view('mahasiswa.pengurus.keanggotaan', compact('rows', 'ukmPengurus', 'filterUkm', 'jabatanOptions'));
    }

    public function keanggotaanUpdate(Request $request, int $id)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $managedIds = $this->managedUkm()->pluck('id_ukm');

        $item = Keanggotaan::findOrFail($id);
        if (! $managedIds->contains($item->id_ukm)) {
            return back()->with('error', 'Anda bukan pengurus pada UKM tersebut.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:pending,aktif,ditolak'],
            'jabatan' => ['required', 'string', 'max:100'],
        ]);

        $item->update([
            'status' => $validated['status'],
            'jabatan' => trim($validated['jabatan']),
            'diproses_oleh' => $mahasiswa->id_mahasiswa,
        ]);

        return back()->with('success', 'Status dan jabatan keanggotaan berhasil diperbarui.');
    }

    public function kegiatanIndex()
    {
        $ukmPengurus = $this->managedUkm();
        $managedIds = $ukmPengurus->pluck('id_ukm');

        $items = Kegiatan::with('ukm')
            ->whereIn('id_ukm', $managedIds)
            ->orderByDesc('tanggal')
            ->get();

        return view('mahasiswa.pengurus.kegiatan', compact('items', 'ukmPengurus'));
    }

    public function kegiatanStore(Request $request)
    {
        $managedIds = $this->managedUkm()->pluck('id_ukm');
        $validated = $request->validate([
            'id_ukm' => ['required', 'integer'],
            'nama_kegiatan' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
        ]);

        if (! $managedIds->contains((int) $validated['id_ukm'])) {
            return back()->with('error', 'Anda hanya dapat menambah kegiatan pada UKM yang Anda kelola.');
        }

        Kegiatan::create($validated);
        return back()->with('success', 'Kegiatan UKM berhasil ditambahkan.');
    }

    public function kegiatanUpdate(Request $request, int $id)
    {
        $managedIds = $this->managedUkm()->pluck('id_ukm');
        $kegiatan = Kegiatan::findOrFail($id);

        if (! $managedIds->contains($kegiatan->id_ukm)) {
            return back()->with('error', 'Anda tidak berhak mengelola kegiatan UKM ini.');
        }

        $validated = $request->validate([
            'id_ukm' => ['required', 'integer'],
            'nama_kegiatan' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'lokasi' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string'],
        ]);

        if (! $managedIds->contains((int) $validated['id_ukm'])) {
            return back()->with('error', 'Anda tidak berhak memindahkan kegiatan ke UKM lain.');
        }

        $kegiatan->update($validated);
        return back()->with('success', 'Kegiatan UKM berhasil diperbarui.');
    }

    public function kegiatanDestroy(int $id)
    {
        $managedIds = $this->managedUkm()->pluck('id_ukm');
        $kegiatan = Kegiatan::findOrFail($id);

        if (! $managedIds->contains($kegiatan->id_ukm)) {
            return back()->with('error', 'Anda tidak berhak menghapus kegiatan UKM ini.');
        }

        $kegiatan->delete();
        return back()->with('success', 'Kegiatan UKM berhasil dihapus.');
    }

    public function verifikasiIndex()
    {
        $managedIds = $this->managedUkm()->pluck('id_ukm');

        $items = Partisipasi::with(['mahasiswa', 'kegiatan.ukm', 'lomba', 'verifikator'])
            ->where(function ($q) use ($managedIds) {
                $q->whereHas('kegiatan', fn ($kq) => $kq->whereIn('id_ukm', $managedIds))
                    ->orWhere(function ($lq) use ($managedIds) {
                        $lq->whereNotNull('id_lomba')
                            ->whereHas('mahasiswa.keanggotaans', fn ($mq) => $mq->where('status', 'aktif')->whereIn('id_ukm', $managedIds));
                    });
            })
            ->orderByRaw("FIELD(status, 'pending', 'diverifikasi', 'valid')")
            ->orderByDesc('id_partisipasi')
            ->get();

        return view('mahasiswa.pengurus.verifikasi', compact('items'));
    }

    public function verifikasiApprove(int $id)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $managedIds = $this->managedUkm()->pluck('id_ukm');
        $item = Partisipasi::with('kegiatan')->findOrFail($id);

        $authorized = ($item->kegiatan && $managedIds->contains($item->kegiatan->id_ukm))
            || ($item->id_lomba && Keanggotaan::where('id_mahasiswa', $item->id_mahasiswa)
                ->where('status', 'aktif')
                ->whereIn('id_ukm', $managedIds)
                ->exists());

        if (! $authorized) {
            return back()->with('error', 'Partisipasi ini bukan berasal dari anggota/kegiatan UKM Anda.');
        }
        if ($item->status !== 'pending') {
            return back()->with('error', 'Hanya klaim berstatus pending yang dapat diverifikasi tahap 1.');
        }

        $item->update([
            'status' => 'diverifikasi',
            'diverifikasi_oleh' => $mahasiswa->id_mahasiswa,
        ]);

        return back()->with('success', 'Verifikasi tahap 1 berhasil. Menunggu validasi akhir oleh Dosen Pembimbing.');
    }
}
