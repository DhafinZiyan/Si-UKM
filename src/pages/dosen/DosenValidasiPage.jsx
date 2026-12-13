import { useEffect, useState } from 'react';
import LabelStatus from '../../components/LabelStatus';
import { apiFetch } from '../../utils/api';

export default function DosenValidasiPage() {
  const [items, setItems] = useState([]);
  const [poinMap, setPoinMap] = useState({});
  const [refreshKey, setRefreshKey] = useState(0);
  const [feedback, setFeedback] = useState({ type: '', text: '' });

  useEffect(() => {
    let active = true;
    apiFetch('/api/dosen/partisipasi')
      .then((res) => {
        if (!active) return;
        const data = res.data || [];
        setItems(data);
        const initialPoin = {};
        for (const item of data) {
          initialPoin[item.id_partisipasi] = item.poin_skpi > 0 ? String(item.poin_skpi) : '15';
        }
        setPoinMap(initialPoin);
      })
      .catch((err) => {
        if (active) setFeedback({ type: 'error', text: err.message });
      });
    return () => {
      active = false;
    };
  }, [refreshKey]);

  async function handleValidate(idPartisipasi) {
    setFeedback({ type: '', text: '' });
    const poin = Number(poinMap[idPartisipasi]);
    try {
      const res = await apiFetch(`/api/dosen/partisipasi/${idPartisipasi}/validasi`, {
        method: 'PUT',
        body: JSON.stringify({ poin_skpi: poin }),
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
        <h2 className="text-base font-bold text-slate-900">Validasi Akhir & Penetapan Poin SKPI</h2>
        <p className="text-xs text-slate-500">
          Klaim yang sudah berstatus <strong>diverifikasi</strong> oleh Pengurus UKM dapat Anda validasi dan diberi bobot poin SKPI.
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
              <th className="px-4 py-3">Poin SKPI</th>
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
                  <div className="text-xs text-slate-500">
                    {item.nama_ukm || item.penyelenggara}
                  </div>
                </td>
                <td className="px-4 py-3">
                  <div className="text-xs font-semibold text-slate-800">{item.peran}</div>
                  <div className="text-xs text-slate-500">{item.hasil_capaian}</div>
                </td>
                <td className="px-4 py-3 space-y-1">
                  <LabelStatus nilai={item.status} />
                  {item.diverifikasi_oleh_nama && (
                    <div className="text-[11px] text-slate-500">
                      Verif: {item.diverifikasi_oleh_nama}
                    </div>
                  )}
                </td>
                <td className="px-4 py-3">
                  {item.status === 'diverifikasi' ? (
                    <input
                      type="number"
                      min={1}
                      max={100}
                      value={poinMap[item.id_partisipasi] ?? '15'}
                      onChange={(e) =>
                        setPoinMap((prev) => ({
                          ...prev,
                          [item.id_partisipasi]: e.target.value,
                        }))
                      }
                      className="w-20 rounded-lg border border-slate-300 px-2.5 py-1 text-sm font-semibold"
                    />
                  ) : (
                    <span className="font-bold text-indigo-700">{item.poin_skpi}</span>
                  )}
                </td>
                <td className="px-4 py-3 text-right">
                  {item.status === 'diverifikasi' ? (
                    <button
                      onClick={() => handleValidate(item.id_partisipasi)}
                      className="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white"
                    >
                      Sahkan Valid
                    </button>
                  ) : (
                    <span className="text-xs text-slate-400">
                      {item.status === 'valid' ? 'Sudah Sah' : 'Menunggu Pengurus'}
                    </span>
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
