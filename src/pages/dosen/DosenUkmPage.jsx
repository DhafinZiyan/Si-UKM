import { useEffect, useState } from 'react';
import InfoUkm from '../../components/InfoUkm';
import { getFakultasByProdi } from '../../constants/prodiUpi';
import { apiFetch } from '../../utils/api';

export default function DosenUkmPage() {
  const [ukmList, setUkmList] = useState([]);
  const [selectedUkmId, setSelectedUkmId] = useState(null);
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    apiFetch('/api/dosen/ukm')
      .then((res) => setUkmList(res.data || []))
      .catch((err) => setError(err.message))
      .finally(() => setLoading(false));
  }, []);

  if (loading) return <p className="text-sm text-slate-500">Memuat daftar UKM bimbingan...</p>;
  if (error) return <div className="rounded-xl bg-rose-50 p-4 text-sm text-rose-700">{error}</div>;

  return (
    <div className="space-y-6">
      {ukmList.length === 0 ? (
        <div className="rounded-2xl bg-white border border-slate-200 p-6 text-sm text-slate-500">
          Anda belum ditugaskan sebagai pembimbing UKM mana pun.
        </div>
      ) : (
        ukmList.map((u) => (
          <div
            key={u.id_ukm}
            className="rounded-2xl bg-white border border-slate-200 p-5 shadow-xs space-y-4"
          >
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
              <div>
                <span className="rounded-full bg-teal-50 border border-teal-200 px-2.5 py-0.5 text-xs font-semibold text-teal-700">
                  {u.kategori}
                </span>
                <h2 className="text-lg font-bold text-slate-900 mt-1">{u.nama_ukm}</h2>
                <p className="text-sm text-slate-600">{u.deskripsi}</p>
              </div>
              <button
                onClick={() => setSelectedUkmId(u.id_ukm)}
                className="shrink-0 rounded-lg bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-xs font-semibold text-white"
              >
                Lihat Semua {u.jumlah_anggota_aktif} Anggota & Bagan
              </button>
            </div>

            <div>
              <h3 className="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                Pengurus Inti ({u.pengurus.length})
              </h3>
              <div className="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-4">
                {u.pengurus.map((p) => (
                  <div key={p.id_keanggotaan} className="rounded-xl bg-slate-50 border border-slate-200 p-3">
                    <div className="text-xs font-semibold text-indigo-700">{p.jabatan}</div>
                    <div className="text-sm font-bold text-slate-900 mt-0.5">{p.nama}</div>
                    <div className="text-xs text-slate-500">{p.nim} • {p.prodi} ({getFakultasByProdi(p.prodi)})</div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        ))
      )}

      <InfoUkm idUkm={selectedUkmId} onTutup={() => setSelectedUkmId(null)} />
    </div>
  );
}
