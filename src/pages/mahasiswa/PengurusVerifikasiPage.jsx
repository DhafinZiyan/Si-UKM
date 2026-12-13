import { useEffect, useState } from 'react';
import LabelStatus from '../../components/LabelStatus';
import { apiFetch } from '../../utils/api';

export default function PengurusVerifikasiPage() {
  const [items, setItems] = useState([]);
  const [refreshKey, setRefreshKey] = useState(0);
  const [feedback, setFeedback] = useState({ type: '', text: '' });

  useEffect(() => {
    let active = true;
    apiFetch('/api/pengurus/partisipasi')
      .then((res) => {
        if (active) setItems(res.data || []);
      })
      .catch((err) => {
        if (active) setFeedback({ type: 'error', text: err.message });
      });
    return () => {
      active = false;
    };
  }, [refreshKey]);

  async function handleVerify(idPartisipasi) {
    setFeedback({ type: '', text: '' });
    try {
      const res = await apiFetch(`/api/pengurus/partisipasi/${idPartisipasi}/verifikasi`, {
        method: 'PUT',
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

      <div>
        <h2 className="text-base font-bold text-slate-900">Verifikasi Tahap 1 Partisipasi Anggota</h2>
        <p className="text-xs text-slate-500">
          Verifikasi klaim berstatus <strong>pending</strong> agar dapat diteruskan ke Dosen Pembimbing untuk penetapan poin SKPI.
        </p>
      </div>

      <div className="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-x-auto">
        <table className="w-full text-left text-sm">
          <thead className="bg-slate-100 text-xs uppercase text-slate-600">
            <tr>
              <th className="px-4 py-3">Mahasiswa</th>
              <th className="px-4 py-3">Kegiatan / Lomba</th>
              <th className="px-4 py-3">Peran & Capaian</th>
              <th className="px-4 py-3">Status</th>
              <th className="px-4 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-slate-100">
            {items.map((item) => (
              <tr key={item.id_partisipasi} className="hover:bg-slate-50">
                <td className="px-4 py-3">
                  <div className="font-semibold text-slate-900">{item.nama_mahasiswa}</div>
                  <div className="text-xs text-slate-500">{item.nim} • {item.prodi}</div>
                </td>
                <td className="px-4 py-3">
                  <div className="font-medium text-slate-800">
                    {item.nama_kegiatan || item.nama_lomba}
                  </div>
                  <div className="text-xs text-slate-500">{item.nama_ukm || 'Lomba Eksternal'}</div>
                </td>
                <td className="px-4 py-3">
                  <div className="text-xs font-semibold text-slate-800">{item.peran}</div>
                  <div className="text-xs text-slate-500">{item.hasil_capaian}</div>
                </td>
                <td className="px-4 py-3 space-y-1">
                  <LabelStatus nilai={item.status} />
                  {item.diverifikasi_oleh_nama && (
                    <div className="text-[11px] text-slate-500">
                      Oleh: {item.diverifikasi_oleh_nama}
                    </div>
                  )}
                </td>
                <td className="px-4 py-3 text-right">
                  {item.status === 'pending' ? (
                    <button
                      onClick={() => handleVerify(item.id_partisipasi)}
                      className="rounded-lg bg-sky-600 hover:bg-sky-700 px-3 py-1.5 text-xs font-semibold text-white"
                    >
                      Verifikasi Tahap 1
                    </button>
                  ) : (
                    <span className="text-xs text-slate-400">Sudah diproses</span>
                  )}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}
