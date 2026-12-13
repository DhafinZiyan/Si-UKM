import { useEffect, useState } from 'react';
import LabelStatus from '../../components/LabelStatus';
import { apiFetch } from '../../utils/api';
import { UPI_PRODI_LIST } from '../../constants/prodiUpi';

const EMPTY_FORM = {
  username: '',
  email: '',
  password: '',
  role: 'mahasiswa',
  nama: '',
  no_telp: '',
  nip: '',
  nim: '',
  prodi: UPI_PRODI_LIST[0],
};

export default function AdminUsersPage() {
  const [users, setUsers] = useState([]);
  const [roleFilter, setRoleFilter] = useState('semua');
  const [search, setSearch] = useState('');
  const [form, setForm] = useState(EMPTY_FORM);
  const [editingId, setEditingId] = useState(null);
  const [loading, setLoading] = useState(true);
  const [refreshKey, setRefreshKey] = useState(0);
  const [feedback, setFeedback] = useState({ type: '', text: '' });

  useEffect(() => {
    let active = true;
    apiFetch('/api/admin/users')
      .then((res) => {
        if (active) setUsers(res.data || []);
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

  function startEdit(u) {
    setEditingId(u.id_user);
    setForm({
      username: u.username || '',
      email: u.email || '',
      password: '',
      role: u.role || 'mahasiswa',
      nama: u.nama || '',
      no_telp: u.no_telp || '',
      nip: u.nip || '',
      nim: u.nim || '',
      prodi: u.prodi || UPI_PRODI_LIST[0],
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
        await apiFetch(`/api/admin/users/${editingId}`, {
          method: 'PUT',
          body: JSON.stringify(form),
        });
        setFeedback({ type: 'success', text: 'Data user berhasil diperbarui.' });
      } else {
        await apiFetch('/api/admin/users', {
          method: 'POST',
          body: JSON.stringify(form),
        });
        setFeedback({ type: 'success', text: 'User baru berhasil ditambahkan.' });
      }
      resetForm();
      setRefreshKey((k) => k + 1);
    } catch (err) {
      setFeedback({ type: 'error', text: err.message });
    }
  }

  async function handleDelete(u) {
    if (!window.confirm(`Hapus user "${u.username}" (${u.nama})?`)) return;
    setFeedback({ type: '', text: '' });
    try {
      await apiFetch(`/api/admin/users/${u.id_user}`, { method: 'DELETE' });
      setFeedback({ type: 'success', text: `User ${u.username} berhasil dihapus.` });
      setRefreshKey((k) => k + 1);
    } catch (err) {
      setFeedback({ type: 'error', text: err.message });
    }
  }

  const filtered = users.filter((u) => {
    if (roleFilter !== 'semua' && u.role !== roleFilter) return false;
    const q = search.toLowerCase();
    return (
      u.username.toLowerCase().includes(q) ||
      u.email.toLowerCase().includes(q) ||
      (u.nama || '').toLowerCase().includes(q) ||
      (u.nim || '').toLowerCase().includes(q) ||
      (u.nip || '').toLowerCase().includes(q)
    );
  });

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

      {/* Form Tambah / Edit User */}
      <form
        onSubmit={handleSubmit}
        className="rounded-2xl bg-white border border-slate-200 p-5 shadow-xs space-y-4"
      >
        <div className="flex items-center justify-between">
          <h2 className="text-base font-bold text-slate-900">
            {editingId ? `Edit User #${editingId}` : 'Tambah User Baru'}
          </h2>
          {editingId && (
            <button
              type="button"
              onClick={resetForm}
              className="text-xs font-semibold text-slate-500 hover:text-slate-800"
            >
              Batal Edit
            </button>
          )}
        </div>

        <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
          <input
            type="text"
            required
            placeholder="Username"
            value={form.username}
            onChange={(e) => setForm({ ...form, username: e.target.value })}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
          />
          <input
            type="email"
            required
            placeholder="Email"
            value={form.email}
            onChange={(e) => setForm({ ...form, email: e.target.value })}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
          />
          <input
            type="password"
            required={!editingId}
            placeholder={editingId ? 'Password baru (opsional)' : 'Password (min 6 char)'}
            value={form.password}
            onChange={(e) => setForm({ ...form, password: e.target.value })}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
          />
          <select
            value={form.role}
            onChange={(e) => setForm({ ...form, role: e.target.value })}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white"
          >
            <option value="mahasiswa">Mahasiswa</option>
            <option value="dosen">Dosen</option>
            <option value="admin">Admin</option>
          </select>

          <input
            type="text"
            required
            placeholder="Nama Lengkap"
            value={form.nama}
            onChange={(e) => setForm({ ...form, nama: e.target.value })}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
          />
          <input
            type="text"
            required
            placeholder="No. Telepon"
            value={form.no_telp}
            onChange={(e) => setForm({ ...form, no_telp: e.target.value })}
            className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
          />

          {form.role === 'dosen' && (
            <input
              type="text"
              required
              placeholder="NIP Dosen"
              value={form.nip}
              onChange={(e) => setForm({ ...form, nip: e.target.value })}
              className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
            />
          )}

          {form.role === 'mahasiswa' && (
            <>
              <input
                type="text"
                required
                placeholder="NIM Mahasiswa"
                value={form.nim}
                onChange={(e) => setForm({ ...form, nim: e.target.value })}
                className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
              />
              <input
                type="text"
                required
                list="admin-upi-prodi-options"
                placeholder="Program Studi (UPI)"
                value={form.prodi}
                onChange={(e) => setForm({ ...form, prodi: e.target.value })}
                className="rounded-lg border border-slate-300 px-3 py-2 text-sm"
              />
              <datalist id="admin-upi-prodi-options">
                {UPI_PRODI_LIST.map((p) => (
                  <option key={p} value={p} />
                ))}
              </datalist>
            </>
          )}
        </div>

        <div className="flex justify-end">
          <button
            type="submit"
            className="rounded-lg bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-sm font-semibold text-white"
          >
            {editingId ? 'Simpan Perubahan' : 'Tambah User'}
          </button>
        </div>
      </form>

      {/* Tabel Data User */}
      <div className="rounded-2xl bg-white border border-slate-200 shadow-xs overflow-hidden">
        <div className="p-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div className="flex flex-wrap gap-2">
            {['semua', 'admin', 'dosen', 'mahasiswa'].map((r) => (
              <button
                key={r}
                onClick={() => setRoleFilter(r)}
                className={`rounded-lg px-3 py-1.5 text-xs font-semibold capitalize ${
                  roleFilter === r
                    ? 'bg-indigo-600 text-white'
                    : 'bg-slate-100 text-slate-700 hover:bg-slate-200'
                }`}
              >
                {r}
              </button>
            ))}
          </div>
          <input
            type="text"
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            placeholder="Cari username, nama, NIM, atau NIP..."
            className="w-full sm:w-72 rounded-lg border border-slate-300 px-3 py-1.5 text-sm"
          />
        </div>

        <div className="overflow-x-auto max-h-[520px]">
          <table className="w-full text-left text-sm">
            <thead className="sticky top-0 bg-slate-100 text-xs uppercase text-slate-600">
              <tr>
                <th className="px-4 py-3">User</th>
                <th className="px-4 py-3">Nama</th>
                <th className="px-4 py-3">Role</th>
                <th className="px-4 py-3">Identitas (NIM/NIP & Prodi)</th>
                <th className="px-4 py-3">No. Telp</th>
                <th className="px-4 py-3 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100">
              {loading ? (
                <tr>
                  <td colSpan={6} className="px-4 py-6 text-center text-slate-500">
                    Memuat data user...
                  </td>
                </tr>
              ) : (
                filtered.map((u) => (
                  <tr key={u.id_user} className="hover:bg-slate-50">
                    <td className="px-4 py-2.5">
                      <div className="font-semibold text-slate-900">{u.username}</div>
                      <div className="text-xs text-slate-500">{u.email}</div>
                    </td>
                    <td className="px-4 py-2.5 font-medium text-slate-800">{u.nama || '-'}</td>
                    <td className="px-4 py-2.5">
                      <LabelStatus nilai={u.role} />
                    </td>
                    <td className="px-4 py-2.5 text-xs text-slate-600">
                      {u.role === 'dosen' && `NIP: ${u.nip}`}
                      {u.role === 'mahasiswa' && `NIM: ${u.nim} (${u.prodi})`}
                      {u.role === 'admin' && 'Administrator Sistem'}
                    </td>
                    <td className="px-4 py-2.5 text-xs text-slate-600">{u.no_telp || '-'}</td>
                    <td className="px-4 py-2.5 text-right space-x-2 whitespace-nowrap">
                      <button
                        onClick={() => startEdit(u)}
                        className="rounded-md bg-amber-50 border border-amber-200 px-2.5 py-1 text-xs font-semibold text-amber-800 hover:bg-amber-100"
                      >
                        Edit
                      </button>
                      <button
                        onClick={() => handleDelete(u)}
                        className="rounded-md bg-rose-50 border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-100"
                      >
                        Hapus
                      </button>
                    </td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  );
}
