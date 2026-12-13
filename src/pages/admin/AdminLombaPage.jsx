import { useEffect, useState } from 'react';
import { apiFetch } from '../../utils/api';

const EMPTY_FORM = {
  nama_lomba: '',
  penyelenggara: '',
  tenggat_daftar: '',
  tautan: '',
  ukm_ids: [],
};

export default function AdminLombaPage() {
  const [lombaList, setLombaList] = useState([]);
  const [ukmList, setUkmList] = useState([]);
  const [form, setForm] = useState(EMPTY_FORM);
  const [editingId, setEditingId] = useState(null);
  const [refreshKey, setRefreshKey] = useState(0);
  const [feedback, setFeedback] = useState({ type: '', text: '' });

  useEffect(() => {
    let active = true;
    Promise.all([apiFetch('/api/admin/lomba'), apiFetch('/api/admin/ukm')])
      .then(([lbRes, ukmRes]) => {
        if (!active) return;
        setLombaList(lbRes.data || []);
        setUkmList(ukmRes.data || []);
      })
      .catch((err) => {
        if (active) setFeedback({ type: 'error', text: err.message });
      });
    return () => {
      active = false;
    };
  }, [refreshKey]);

  function toggleUkm(idUkm) {
    setForm((prev) => {
      const exists = prev.ukm_ids.includes(idUkm);
      return {
        ...prev,
        ukm_ids: exists
          ? prev.ukm_ids.filter((id) => id !== idUkm)
          : [...prev.ukm_ids, idUkm],
      };
    });
  }

  function startEdit(lb) {
    setEditingId(lb.id_lomba);
    setForm({
      nama_lomba: lb.nama_lomba,
      penyelenggara: lb.penyelenggara,
      tenggat_daftar: lb.tenggat_daftar,
      tautan: lb.tautan,
      ukm_ids: lb.ukm_ids || [],
    });
    setFeedback({ type: '', text: '' });
  }

  function resetForm() {
    setEditingId(null);
    setForm(EMPTY_FORM);
  }

  async function handleSubmit(e) {
    e.preventDefault();
    setFeedback({ type: '', text: '' });
    try {
      if (editingId) {
        await apiFetch(`/api/admin/lomba/${editingId}`, {
          method: 'PUT',
          body: JSON.stringify(form),
        });
        setFeedback({ type: 'success', text: 'Info lomba & rekomendasi UKM berhasil diperbarui.' });
      } else {
        await apiFetch('/api/admin/lomba', {
          method: 'POST',
          body: JSON.stringify(form),
        });
        setFeedback({ type: 'success', text: 'Info lomba baru berhasil ditambahkan.' });
      }
      resetForm();
      setRefreshKey((k) => k + 1);
    } catch (err) {
      setFeedback({ type: 'error', text: err.message });
    }
  }

  async function handleDelete(lb) {
    if (!window.confirm(`Hapus info lomba "${lb.nama_lomba}"?`)) return;
    try {
      await apiFetch(`/api/admin/lomba/${lb.id_lomba}`, { method: 'DELETE' });
      setFeedback({ type: 'success', text: 'Info lomba berhasil dihapus.' });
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
            {editingId ? `Edit Info Lomba #${editingId}` : 'Tambah Info Lomba & Rekomendasi UKM'}
          </h2>
          {editingId && (
            <button type="button" onClick={resetForm} className="text-xs font-semibold text-slate-500">
              Batal Edit
            </button>
          )}
        </div>

        <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
          <input
            type="text"
            required
            placeholder="Nama Lomba"
            value={form.nama_lomba}
            onChange={(e) => setForm({ ...form, nama_lomba: e.target.value })}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
          />
          <input
            type="text"
            required
            placeholder="Penyelenggara"
            value={form.penyelenggara}
            onChange={(e) => setForm({ ...form, penyelenggara: e.target.value })}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
          />
          <input
            type="date"
            required
            value={form.tenggat_daftar}
            onChange={(e) => setForm({ ...form, tenggat_daftar: e.target.value })}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
          />
          <input
            type="url"
            required
            placeholder="https://tautan-lomba.id"
            value={form.tautan}
            onChange={(e) => setForm({ ...form, tautan: e.target.value })}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
          />
        </div>

        <div>
          <div className="text-xs font-semibold text-slate-700 mb-2">
            Tandai Rekomendasi ke UKM Tertentu (`detail_lomba_ukm`):
          </div>
          <div className="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
            {ukmList.map((u) => (
              <label
                key={u.id_ukm}
                className="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs cursor-pointer hover:bg-slate-50"
              >
                <input
                  type="checkbox"
                  checked={form.ukm_ids.includes(u.id_ukm)}
                  onChange={() => toggleUkm(u.id_ukm)}
                  className="rounded text-indigo-600"
                />
                <span className="font-medium text-slate-800">{u.nama_ukm}</span>
              </label>
            ))}
          </div>
        </div>

        <div className="flex justify-end">
          <button
            type="submit"
            className="rounded-lg bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-sm font-semibold text-white"
          >
            {editingId ? 'Simpan Perubahan' : 'Tambah Lomba'}
          </button>
        </div>
      </form>

      <div className="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-x-auto">
        <table className="w-full text-left text-sm">
          <thead className="bg-slate-100 text-xs uppercase text-slate-600">
            <tr>
              <th className="px-4 py-3">Lomba & Penyelenggara</th>
              <th className="px-4 py-3">Tenggat</th>
              <th className="px-4 py-3">Rekomendasi UKM</th>
              <th className="px-4 py-3 text-right">Aksi</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-slate-100">
            {lombaList.map((lb) => (
              <tr key={lb.id_lomba} className="hover:bg-slate-50">
                <td className="px-4 py-3">
                  <div className="font-semibold text-slate-900">{lb.nama_lomba}</div>
                  <div className="text-xs text-slate-500">{lb.penyelenggara}</div>
                </td>
                <td className="px-4 py-3 text-xs font-mono">{lb.tenggat_daftar}</td>
                <td className="px-4 py-3">
                  <div className="flex flex-wrap gap-1">
                    {lb.rekomendasi_ukm?.length > 0 ? (
                      lb.rekomendasi_ukm.map((name) => (
                        <span
                          key={name}
                          className="rounded bg-teal-50 border border-teal-200 px-2 py-0.5 text-[11px] font-medium text-teal-800"
                        >
                          {name}
                        </span>
                      ))
                    ) : (
                      <span className="text-xs text-slate-400">Umum (tanpa tag UKM)</span>
                    )}
                  </div>
                </td>
                <td className="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                  <button
                    onClick={() => startEdit(lb)}
                    className="rounded-md bg-amber-50 border border-amber-200 px-2.5 py-1 text-xs font-semibold text-amber-800"
                  >
                    Edit
                  </button>
                  <button
                    onClick={() => handleDelete(lb)}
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
