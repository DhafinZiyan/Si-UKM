import { useEffect, useState } from 'react';
import LabelStatus from '../../components/LabelStatus';
import InfoUkm from '../../components/InfoUkm';
import { apiFetch } from '../../utils/api';

export default function MahasiswaUkmPage() {
  const [ukmList, setUkmList] = useState([]);
  const [selectedUkmId, setSelectedUkmId] = useState(null);
  const [feedback, setFeedback] = useState({ type: '', text: '' });
  const [loading, setLoading] = useState(true);
  const [refreshKey, setRefreshKey] = useState(0);

  useEffect(() => {
    let active = true;
    apiFetch('/api/mahasiswa/ukm')
      .then((res) => {
        if (active) setUkmList(res.data || []);
      })
      .catch((err) => {
        if (active) setFeedback({ type: 'error', text: err.message });
      })
      .finally(() => {
        if (active) setLoading(false);
      });
    return () => {
      active = false;
    };
  }, [refreshKey]);

  async function handleDaftar(ukm) {
    setFeedback({ type: '', text: '' });
    try {
      const res = await apiFetch('/api/mahasiswa/keanggotaan', {
        method: 'POST',
        body: JSON.stringify({ id_ukm: ukm.id_ukm }),
      });
      setFeedback({ type: 'success', text: res.message });
      setRefreshKey((k) => k + 1);
    } catch (err) {
      setFeedback({ type: 'error', text: err.message });
    }
  }

  return (
    <div className="space-y-5">
      {feedback.text && (
        <div
          className={`rounded-xl border p-3.5 text-sm ${
            feedback.type === 'error'
              ? 'bg-rose-50 border-rose-200 text-rose-700'
              : 'bg-emerald-50 border-emerald-200 text-emerald-700'
          }`}
        >
          {feedback.text}
        </div>
      )}

      {loading ? (
        <p className="text-sm text-slate-500">Memuat daftar UKM...</p>
      ) : (
        <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
          {ukmList.map((u) => (
            <div
              key={u.id_ukm}
              className="rounded-2xl bg-white border border-slate-200 p-5 shadow-xs flex flex-col justify-between gap-4"
            >
              <div>
                <div className="flex items-center justify-between gap-2 mb-2">
                  <span className="rounded-full bg-indigo-50 text-indigo-700 px-2.5 py-0.5 text-xs font-semibold">
                    {u.kategori}
                  </span>
                  {u.status_saya && <LabelStatus nilai={u.status_saya} />}
                </div>
                <h3 className="font-bold text-slate-900">{u.nama_ukm}</h3>
                <p className="text-xs text-slate-500 mt-1">
                  Pembina: {u.nama_dosen} • {u.jumlah_anggota} anggota aktif
                </p>
                <p className="text-sm text-slate-600 mt-2 line-clamp-3">{u.deskripsi}</p>
                {u.jabatan_saya && u.status_saya === 'aktif' && (
                  <p className="mt-2 text-xs font-semibold text-indigo-700">
                    Jabatan Anda: {u.jabatan_saya}
                  </p>
                )}
              </div>

              <div className="flex items-center gap-2 pt-3 border-t border-slate-100">
                <button
                  type="button"
                  onClick={() => setSelectedUkmId(u.id_ukm)}
                  className="flex-1 rounded-lg border border-slate-300 hover:bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700"
                >
                  Detail & Struktur
                </button>
                {(!u.status_saya || u.status_saya === 'ditolak') && (
                  <button
                    type="button"
                    onClick={() => handleDaftar(u)}
                    className="flex-1 rounded-lg bg-indigo-600 hover:bg-indigo-700 px-3 py-2 text-xs font-semibold text-white"
                  >
                    {u.status_saya === 'ditolak' ? 'Daftar Ulang' : 'Daftar Anggota'}
                  </button>
                )}
              </div>
            </div>
          ))}
        </div>
      )}

      <InfoUkm idUkm={selectedUkmId} onTutup={() => setSelectedUkmId(null)} />
    </div>
  );
}
