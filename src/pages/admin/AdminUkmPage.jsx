import { useEffect, useState } from 'react';
import { apiFetch } from '../../utils/api';

const EMPTY_FORM = {
  id_dosen: '',
  nama_ukm: '',
  kategori: 'Olahraga',
  deskripsi: '',
};

export default function AdminUkmPage() {
  const [ukmList, setUkmList] = useState([]);
  const [dosenList, setDosenList] = useState([]);
  const [form, setForm] = useState(EMPTY_FORM);
  const [editingId, setEditingId] = useState(null);
  const [refreshKey, setRefreshKey] = useState(0);
  const [feedback, setFeedback] = useState({ type: '', text: '' });

  useEffect(() => {
    let active = true;
    Promise.all([apiFetch('/api/admin/ukm'), apiFetch('/api/admin/dosen')])
      .then(([ukmRes, dosenRes]) => {
        if (!active) return;
        setUkmList(ukmRes.data || []);
        const dosens = dosenRes.data || [];
        setDosenList(dosens);
        if (dosens.length > 0) {
          setForm((prev) =>
            prev.id_dosen ? prev : { ...prev, id_dosen: String(dosens[0].id_dosen) }
          );
        }
      })
      .catch((err) => {
        if (active) setFeedback({ type: 'error', text: err.message });
      });
    return () => {
      active = false;
    };
  }, [refreshKey]);

  function startEdit(ukm) {
    setEditingId(ukm.id_ukm);
    setForm({
      id_dosen: String(ukm.id_dosen),
      nama_ukm: ukm.nama_ukm,
      kategori: ukm.kategori,
      deskripsi: ukm.deskripsi,
    });
    setFeedback({ type: '', text: '' });
  }

  function resetForm() {
    setEditingId(null);
    setForm({
      ...EMPTY_FORM,
      id_dosen: dosenList[0] ? String(dosenList[0].id_dosen) : '',
    });
  }

  async function handleSubmit(e) {
    e.preventDefault();
    setFeedback({ type: '', text: '' });
    try {
      if (editingId) {
        await apiFetch(`/api/admin/ukm/${editingId}`, {
          method: 'PUT',
          body: JSON.stringify(form),
        });
        setFeedback({ type: 'success', text: 'Data UKM berhasil diperbarui.' });
      } else {
        await apiFetch('/api/admin/ukm', {
          method: 'POST',
          body: JSON.stringify(form),
        });
        setFeedback({ type: 'success', text: 'UKM baru berhasil ditambahkan.' });
      }
      resetForm();
      setRefreshKey((k) => k + 1);
    } catch (err) {
      setFeedback({ type: 'error', text: err.message });
    }
  }

  async function handleDelete(ukm) {
    if (!window.confirm(`Hapus UKM "${ukm.nama_ukm}"?`)) return;
    try {
      await apiFetch(`/api/admin/ukm/${ukm.id_ukm}`, { method: 'DELETE' });
      setFeedback({ type: 'success', text: `UKM ${ukm.nama_ukm} dihapus.` });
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
            {editingId ? `Edit UKM #${editingId}` : 'Tambah UKM Baru'}
          </h2>
          {editingId && (
            <button type="button" onClick={resetForm} className="text-xs font-semibold text-slate-500">
              Batal Edit
            </button>
          )}
        </div>

        <div className="grid gap-3 sm:grid-cols-3">
          <input
            type="text"
            required
            placeholder="Nama UKM"
            value={form.nama_ukm}
            onChange={(e) => setForm({ ...form, nama_ukm: e.target.value })}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
          />
          <input
            type="text"
            required
            placeholder="Kategori (Olahraga, Seni, dll)"
            value={form.kategori}
            onChange={(e) => setForm({ ...form, kategori: e.target.value })}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
          />
          <select
            required
            value={form.id_dosen}
            onChange={(e) => setForm({ ...form, id_dosen: e.target.value })}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white"
          >
            <option value="">-- Pilih Dosen Pembimbing --</option>
            {dosenList.map((d) => (
              <option key={d.id_dosen} value={d.id_dosen}>
                {d.nama} ({d.nip})
              </option>
            ))}
          </select>
        </div>

        <textarea
          required
          rows={2}
          placeholder="Deskripsi singkat UKM"
          value={form.deskripsi}
          onChange={(e) => setForm({ ...form, deskripsi: e.target.value })}
          className="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
        />

        <div className="flex justify-end">
          <button
            type="submit"
            className="rounded-lg bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-sm font-semibold text-white"
          >
            {editingId ? 'Simpan Perubahan' : 'Tambah UKM'}
          </button>
        </div>
      </form>

      <div className="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-x-auto">
        <table className="w-full text-left text-sm">
          <thead className="bg-slate-100 text-xs uppercase text-slate-600">
            <tr>
              <th className="px-4 py-3">Nama UKM</th>
              <th className="px-4 py-3">Kategori</th>
              <th className="px-4 py-3">Dosen Pembimbing</th>
              <th className="px-4 py-3">Anggota Aktif</th>
              <th className="px-4 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-slate-100">
            {ukmList.map((u) => (
              <tr key={u.id_ukm} className="hover:bg-slate-50">
                <td className="px-4 py-3">
                  <div className="font-semibold text-slate-900">{u.nama_ukm}</div>
                  <div className="text-xs text-slate-500 line-clamp-1">{u.deskripsi}</div>
                </td>
                <td className="px-4 py-3 text-xs font-medium text-indigo-700">{u.kategori}</td>
                <td className="px-4 py-3 text-xs text-slate-700">{u.nama_dosen}</td>
                <td className="px-4 py-3 text-xs font-semibold text-slate-700">{u.jumlah_anggota} orang</td>
                <td className="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                  <button
                    onClick={() => startEdit(u)}
                    className="rounded-md bg-amber-50 border border-amber-200 px-2.5 py-1 text-xs font-semibold text-amber-800"
                  >
                    Edit
                  </button>
                  <button
                    onClick={() => handleDelete(u)}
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
