import { useEffect, useState } from 'react';
import { apiFetch } from '../../utils/api';

const EMPTY_FORM = {
  id_ukm: '',
  nama_kegiatan: '',
  tanggal: '',
  lokasi: '',
  deskripsi: '',
};

export default function PengurusKegiatanPage() {
  const [items, setItems] = useState([]);
  const [ukmPengurus, setUkmPengurus] = useState([]);
  const [form, setForm] = useState(EMPTY_FORM);
  const [editingId, setEditingId] = useState(null);
  const [refreshKey, setRefreshKey] = useState(0);
  const [feedback, setFeedback] = useState({ type: '', text: '' });

  useEffect(() => {
    let active = true;
    apiFetch('/api/pengurus/kegiatan')
      .then((res) => {
        if (!active) return;
        setItems(res.data || []);
        const ukms = res.ukm_pengurus || [];
        setUkmPengurus(ukms);
        if (ukms.length > 0) {
          setForm((prev) => (prev.id_ukm ? prev : { ...prev, id_ukm: String(ukms[0].id_ukm) }));
        }
      })
      .catch((err) => {
        if (active) setFeedback({ type: 'error', text: err.message });
      });
    return () => {
      active = false;
    };
  }, [refreshKey]);

  function startEdit(kg) {
    setEditingId(kg.id_kegiatan);
    setForm({
      id_ukm: String(kg.id_ukm),
      nama_kegiatan: kg.nama_kegiatan,
      tanggal: kg.tanggal,
      lokasi: kg.lokasi,
      deskripsi: kg.deskripsi,
    });
    setFeedback({ type: '', text: '' });
  }

  function resetForm() {
    setEditingId(null);
    setForm({
      ...EMPTY_FORM,
      id_ukm: ukmPengurus[0] ? String(ukmPengurus[0].id_ukm) : '',
    });
  }

  async function handleSubmit(e) {
    e.preventDefault();
    setFeedback({ type: '', text: '' });
    try {
      if (editingId) {
        await apiFetch(`/api/pengurus/kegiatan/${editingId}`, {
          method: 'PUT',
          body: JSON.stringify(form),
        });
        setFeedback({ type: 'success', text: 'Kegiatan UKM berhasil diperbarui.' });
      } else {
        await apiFetch('/api/pengurus/kegiatan', {
          method: 'POST',
          body: JSON.stringify(form),
        });
        setFeedback({ type: 'success', text: 'Kegiatan UKM baru berhasil ditambahkan.' });
      }
      resetForm();
      setRefreshKey((k) => k + 1);
    } catch (err) {
      setFeedback({ type: 'error', text: err.message });
    }
  }

  async function handleDelete(kg) {
    if (!window.confirm(`Hapus kegiatan "${kg.nama_kegiatan}"?`)) return;
    try {
      await apiFetch(`/api/pengurus/kegiatan/${kg.id_kegiatan}`, { method: 'DELETE' });
      setFeedback({ type: 'success', text: 'Kegiatan berhasil dihapus.' });
      setRefreshKey((k) => k + 1);
    } catch (err) {
      setFeedback({ type: 'error', text: err.message });
    }
  }

  return (
    <div className="space-y-6">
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

      <form
        onSubmit={handleSubmit}
        className="rounded-2xl bg-white border border-slate-200 p-5 shadow-xs space-y-4"
      >
        <div className="flex items-center justify-between">
          <h2 className="text-base font-bold text-slate-900">
            {editingId ? `Edit Kegiatan #${editingId}` : 'Tambah Jadwal Kegiatan UKM'}
          </h2>
          {editingId && (
            <button type="button" onClick={resetForm} className="text-xs font-semibold text-slate-500">
              Batal Edit
            </button>
          )}
        </div>

        <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
          <select
            required
            value={form.id_ukm}
            onChange={(e) => setForm({ ...form, id_ukm: e.target.value })}
            className="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"
          >
            {ukmPengurus.map((u) => (
              <option key={u.id_ukm} value={u.id_ukm}>
                {u.nama_ukm}
              </option>
            ))}
          </select>

          <input
            type="text"
            required
            placeholder="Nama Kegiatan"
            value={form.nama_kegiatan}
            onChange={(e) => setForm({ ...form, nama_kegiatan: e.target.value })}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
          />

          <input
            type="date"
            required
            value={form.tanggal}
            onChange={(e) => setForm({ ...form, tanggal: e.target.value })}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
          />

          <input
            type="text"
            required
            placeholder="Lokasi Kegiatan"
            value={form.lokasi}
            onChange={(e) => setForm({ ...form, lokasi: e.target.value })}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
          />
        </div>

        <textarea
          required
          rows={2}
          placeholder="Deskripsi kegiatan"
          value={form.deskripsi}
          onChange={(e) => setForm({ ...form, deskripsi: e.target.value })}
          className="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
        />

        <div className="flex justify-end">
          <button
            type="submit"
            className="rounded-lg bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-sm font-semibold text-white"
          >
            {editingId ? 'Simpan Perubahan' : 'Tambah Kegiatan'}
          </button>
        </div>
      </form>

      <div className="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-x-auto">
        <table className="w-full text-left text-sm">
          <thead className="bg-slate-100 text-xs uppercase text-slate-600">
            <tr>
              <th className="px-4 py-3">Kegiatan</th>
              <th className="px-4 py-3">UKM</th>
              <th className="px-4 py-3">Tanggal & Lokasi</th>
              <th className="px-4 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-slate-100">
            {items.map((kg) => (
              <tr key={kg.id_kegiatan} className="hover:bg-slate-50">
                <td className="px-4 py-3">
                  <div className="font-semibold text-slate-900">{kg.nama_kegiatan}</div>
                  <div className="text-xs text-slate-500">{kg.deskripsi}</div>
                </td>
                <td className="px-4 py-3 text-xs font-medium text-indigo-700">{kg.nama_ukm}</td>
                <td className="px-4 py-3 text-xs text-slate-600">
                  <div className="font-mono">{kg.tanggal}</div>
                  <div>{kg.lokasi}</div>
                </td>
                <td className="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                  <button
                    onClick={() => startEdit(kg)}
                    className="rounded-md bg-amber-50 border border-amber-200 px-2.5 py-1 text-xs font-semibold text-amber-800"
                  >
                    Edit
                  </button>
                  <button
                    onClick={() => handleDelete(kg)}
                    className="rounded-md bg-rose-50 border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-700"
                  >
                    Hapus
                  </button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}
