import { useEffect, useState } from 'react';
import LabelStatus from '../../components/LabelStatus';
import { getFakultasByProdi } from '../../constants/prodiUpi';
import { apiFetch } from '../../utils/api';

const JABATAN_OPTIONS = [
  'Ketua Umum',
  'Wakil Ketua',
  'Sekretaris',
  'Bendahara',
  'Koordinator Divisi Acara',
  'Koordinator Divisi Humas',
  'Koordinator Divisi Kaderisasi',
  'Anggota Biasa',
];

export default function PengurusKeanggotaanPage() {
  const [rows, setRows] = useState([]);
  const [ukmFilter, setUkmFilter] = useState('semua');
  const [ukmPengurus, setUkmPengurus] = useState([]);
  const [edits, setEdits] = useState({});
  const [refreshKey, setRefreshKey] = useState(0);
  const [feedback, setFeedback] = useState({ type: '', text: '' });

  useEffect(() => {
    let active = true;
    apiFetch('/api/pengurus/keanggotaan')
      .then((res) => {
        if (!active) return;
        const data = res.data || [];
        setRows(data);
        setUkmPengurus(res.ukm_pengurus || []);
        const initialEdits = {};
        for (const r of data) {
          initialEdits[r.id_keanggotaan] = { status: r.status, jabatan: r.jabatan };
        }
        setEdits(initialEdits);
      })
      .catch((err) => {
        if (active) setFeedback({ type: 'error', text: err.message });
      });
    return () => {
      active = false;
    };
  }, [refreshKey]);

  async function handleSave(idKeanggotaan) {
    setFeedback({ type: '', text: '' });
    try {
      const res = await apiFetch(`/api/pengurus/keanggotaan/${idKeanggotaan}`, {
        method: 'PUT',
        body: JSON.stringify(edits[idKeanggotaan]),
      });
      setFeedback({ type: 'success', text: res.message });
      setRefreshKey((k) => k + 1);
    } catch (err) {
      setFeedback({ type: 'error', text: err.message });
    }
  }

  const filtered =
    ukmFilter === 'semua' ? rows : rows.filter((r) => String(r.id_ukm) === ukmFilter);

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

      <div className="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 className="text-base font-bold text-slate-900">
            Kelola Pendaftar & Struktur Jabatan UKM
          </h2>
          <p className="text-xs text-slate-500">
            Terima/tolak pendaftar baru dan atur jabatan struktur organisasi anggota UKM Anda.
          </p>
        </div>

        <select
          value={ukmFilter}
          onChange={(e) => setUkmFilter(e.target.value)}
          className="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"
        >
          <option value="semua">Semua UKM Dikelola ({ukmPengurus.length})</option>
          {ukmPengurus.map((u) => (
            <option key={u.id_ukm} value={String(u.id_ukm)}>
              {u.nama_ukm}
            </option>
          ))}
        </select>
      </div>

      <div className="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-x-auto">
        <table className="w-full text-left text-sm">
          <thead className="bg-slate-100 text-xs uppercase text-slate-600">
            <tr>
              <th className="px-4 py-3">Mahasiswa</th>
              <th className="px-4 py-3">UKM</th>
              <th className="px-4 py-3">Jabatan Struktur</th>
              <th className="px-4 py-3">Status</th>
              <th className="px-4 py-3">Diproses Oleh</th>
              <th className="px-4 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-slate-100">
            {filtered.map((r) => {
              const current = edits[r.id_keanggotaan] || { status: r.status, jabatan: r.jabatan };
              return (
                <tr key={r.id_keanggotaan} className="hover:bg-slate-50">
                  <td className="px-4 py-3">
                    <div className="font-semibold text-slate-900">{r.nama_mahasiswa}</div>
                    <div className="text-xs text-slate-500">
                      {r.nim} • {r.prodi} ({getFakultasByProdi(r.prodi)})
                    </div>
                  </td>
                  <td className="px-4 py-3 text-xs font-medium text-slate-700">{r.nama_ukm}</td>
                  <td className="px-4 py-3">
                    <select
                      value={current.jabatan}
                      onChange={(e) =>
                        setEdits((prev) => ({
                          ...prev,
                          [r.id_keanggotaan]: { ...current, jabatan: e.target.value },
                        }))
                      }
                      className="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs"
                    >
                      {JABATAN_OPTIONS.map((j) => (
                        <option key={j} value={j}>
                          {j}
                        </option>
                      ))}
                    </select>
                  </td>
                  <td className="px-4 py-3">
                    <div className="flex items-center gap-2">
                      <select
                        value={current.status}
                        onChange={(e) =>
                          setEdits((prev) => ({
                            ...prev,
                            [r.id_keanggotaan]: { ...current, status: e.target.value },
                          }))
                        }
                        className="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs"
                      >
                        <option value="pending">pending</option>
                        <option value="aktif">aktif</option>
                        <option value="ditolak">ditolak</option>
                      </select>
                      <LabelStatus nilai={r.status} />
                    </div>
                  </td>
                  <td className="px-4 py-3 text-xs text-slate-500">
                    {r.diproses_oleh_nama || '-'}
                  </td>
                  <td className="px-4 py-3 text-right">
                    <button
                      onClick={() => handleSave(r.id_keanggotaan)}
                      className="rounded-lg bg-indigo-600 hover:bg-indigo-700 px-3 py-1.5 text-xs font-semibold text-white"
                    >
                      Simpan
                    </button>
                  </td>
                </tr>
              );
            })}
          </tbody>
        </table>
      </div>
    </div>
  );
}
