import { useEffect, useState } from 'react';
import LabelStatus from '../../components/LabelStatus';
import { apiFetch } from '../../utils/api';

export default function MahasiswaDashboardPage() {
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    apiFetch('/api/mahasiswa/dashboard')
      .then((res) => setData(res.data))
      .catch((err) => setError(err.message))
      .finally(() => setLoading(false));
  }, []);

  if (loading) return <p className="text-sm text-slate-500">Memuat dashboard mahasiswa...</p>;
  if (error) return <div className="rounded-xl bg-rose-50 p-4 text-sm text-rose-700">{error}</div>;

  const skpi = data?.ringkasan_skpi || {};
  const keanggotaan = data?.keanggotaan || [];
  const kegiatan = data?.jadwal_kegiatan || [];
  const lomba = data?.rekomendasi_lomba || [];

  return (
    <div className="space-y-6">
      {/* Ringkasan Statistik */}
      <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div className="rounded-2xl bg-gradient-to-br from-indigo-600 to-indigo-700 text-white p-5 shadow-sm">
          <div className="text-xs font-semibold uppercase tracking-wider text-indigo-100">
            Total Poin SKPI Valid
          </div>
          <div className="text-3xl font-extrabold mt-2">{skpi.total_poin_skpi ?? 0}</div>
          <div className="text-xs text-indigo-100 mt-1">
            {skpi.total_klaim_valid ?? 0} klaim sudah disahkan dosen
          </div>
        </div>

        <div className="rounded-2xl bg-white border border-slate-200 p-5 shadow-xs">
          <div className="text-xs font-semibold uppercase text-slate-500">UKM Diikuti (Aktif)</div>
          <div className="text-3xl font-bold text-slate-900 mt-2">
            {keanggotaan.filter((k) => k.status === 'aktif').length}
          </div>
          <div className="text-xs text-slate-500 mt-1">
            {keanggotaan.filter((k) => k.status === 'pending').length} pendaftaran menunggu persetujuan
          </div>
        </div>

        <div className="rounded-2xl bg-white border border-slate-200 p-5 shadow-xs">
          <div className="text-xs font-semibold uppercase text-slate-500">Klaim Diverifikasi</div>
          <div className="text-3xl font-bold text-sky-700 mt-2">
            {skpi.total_klaim_diverifikasi ?? 0}
          </div>
          <div className="text-xs text-slate-500 mt-1">Menunggu validasi Dosen Pembimbing</div>
        </div>

        <div className="rounded-2xl bg-white border border-slate-200 p-5 shadow-xs">
          <div className="text-xs font-semibold uppercase text-slate-500">Klaim Pending</div>
          <div className="text-3xl font-bold text-amber-600 mt-2">
            {skpi.total_klaim_pending ?? 0}
          </div>
          <div className="text-xs text-slate-500 mt-1">Menunggu verifikasi Pengurus UKM</div>
        </div>
      </div>

      {/* Status Keanggotaan */}
      <div className="rounded-2xl bg-white border border-slate-200 p-5 shadow-xs space-y-3">
        <h2 className="text-base font-bold text-slate-900">Keanggotaan UKM Saya</h2>
        {keanggotaan.length === 0 ? (
          <p className="text-sm text-slate-500">
            Anda belum bergabung dengan UKM mana pun. Silakan buka menu Daftar 12 UKM.
          </p>
        ) : (
          <div className="grid gap-3 md:grid-cols-2">
            {keanggotaan.map((k) => (
              <div
                key={k.id_keanggotaan}
                className="rounded-xl border border-slate-200 p-4 flex items-start justify-between gap-3"
              >
                <div>
                  <div className="font-bold text-sm text-slate-900">{k.nama_ukm}</div>
                  <div className="text-xs text-slate-500 mt-0.5">
                    {k.kategori} • Pembina: {k.nama_dosen}
                  </div>
                  <div className="text-xs font-semibold text-indigo-700 mt-1.5">
                    Jabatan: {k.jabatan}
                  </div>
                </div>
                <LabelStatus nilai={k.status} />
              </div>
            ))}
          </div>
        )}
      </div>

      {/* Jadwal Kegiatan & Rekomendasi Lomba UKM */}
      <div className="grid gap-6 lg:grid-cols-2">
        <div className="rounded-2xl bg-white border border-slate-200 p-5 shadow-xs space-y-3">
          <h2 className="text-base font-bold text-slate-900">Jadwal Kegiatan UKM Saya</h2>
          {kegiatan.length === 0 ? (
            <p className="text-sm text-slate-500">Belum ada jadwal kegiatan untuk UKM aktif Anda.</p>
          ) : (
            <div className="space-y-2.5">
              {kegiatan.map((kg) => (
                <div key={kg.id_kegiatan} className="rounded-xl bg-slate-50 border border-slate-200 p-3.5">
                  <div className="flex items-center justify-between text-xs mb-1">
                    <span className="font-semibold text-indigo-600">{kg.nama_ukm}</span>
                    <span className="font-mono text-slate-600">{kg.tanggal}</span>
                  </div>
                  <div className="font-bold text-sm text-slate-900">{kg.nama_kegiatan}</div>
                  <div className="text-xs text-slate-500 mt-0.5">Lokasi: {kg.lokasi}</div>
                </div>
              ))}
            </div>
          )}
        </div>

        <div className="rounded-2xl bg-white border border-slate-200 p-5 shadow-xs space-y-3">
          <h2 className="text-base font-bold text-slate-900">Rekomendasi Lomba UKM Saya</h2>
          {lomba.length === 0 ? (
            <p className="text-sm text-slate-500">Belum ada rekomendasi lomba untuk UKM aktif Anda.</p>
          ) : (
            <div className="space-y-2.5">
              {lomba.map((lb) => (
                <div key={lb.id_lomba} className="rounded-xl bg-slate-50 border border-slate-200 p-3.5">
                  <div className="flex items-center justify-between gap-2 text-xs mb-1">
                    <span className="font-semibold text-teal-700">{lb.untuk_ukm}</span>
                    <span className="text-amber-700 font-semibold">Tenggat: {lb.tenggat_daftar}</span>
                  </div>
                  <div className="font-bold text-sm text-slate-900">{lb.nama_lomba}</div>
                  <div className="flex items-center justify-between mt-1.5 text-xs">
                    <span className="text-slate-500">{lb.penyelenggara}</span>
                    <a
                      href={lb.tautan}
                      target="_blank"
                      rel="noreferrer"
                      className="font-semibold text-indigo-600 hover:underline"
                    >
                      Tautan ↗
                    </a>
                  </div>
                </div>
              ))}
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
