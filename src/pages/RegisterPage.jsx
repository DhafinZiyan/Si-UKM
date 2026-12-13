import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/authContextValue';
import { UPI_FAKULTAS_LIST, UPI_FAKULTAS_PRODI } from '../constants/prodiUpi';
import TombolTema from '../components/TombolTema';

export default function RegisterPage() {
  const { register } = useAuth();
  const navigate = useNavigate();
  const [fakultas, setFakultas] = useState('');
  const [form, setForm] = useState({
    username: '',
    email: '',
    password: '',
    nim: '',
    nama: '',
    prodi: '',
    no_telp: '',
  });
  const [error, setError] = useState('');
  const [submitting, setSubmitting] = useState(false);

  const prodiOptions = fakultas ? UPI_FAKULTAS_PRODI[fakultas] || [] : [];

  function updateField(field, value) {
    setForm((prev) => ({ ...prev, [field]: value }));
  }

  function handleFakultasChange(nextFakultas) {
    setFakultas(nextFakultas);
    updateField('prodi', '');
  }

  async function handleSubmit(e) {
    e.preventDefault();
    setError('');
    setSubmitting(true);
    try {
      await register(form);
      navigate('/mahasiswa');
    } catch (err) {
      setError(err.message);
    } finally {
      setSubmitting(false);
    }
  }

  return (
    <div className="min-h-screen bg-slate-100 flex items-center justify-center p-4">
      <div className="w-full max-w-lg rounded-2xl bg-white border border-slate-200 p-7 shadow-sm">
        <div className="flex items-center justify-between gap-2">
          <Link to="/" className="text-xs font-semibold text-indigo-600 hover:underline">
            ← Kembali ke Beranda Guest
          </Link>
          <TombolTema />
        </div>
        <h1 className="text-2xl font-bold text-slate-900 mt-2">Registrasi Mahasiswa</h1>
        <p className="text-sm text-slate-500 mb-5">
          Buat akun mahasiswa baru untuk mendaftar UKM dan mengajukan poin SKPI.
        </p>

        {error && (
          <div className="mb-4 rounded-lg bg-rose-50 border border-rose-200 p-3 text-sm text-rose-700">
            {error}
          </div>
        )}

        <form onSubmit={handleSubmit} className="grid gap-4 sm:grid-cols-2">
          <div>
            <label className="block text-xs font-semibold text-slate-700 mb-1">Username</label>
            <input
              type="text"
              required
              value={form.username}
              onChange={(e) => updateField('username', e.target.value)}
              placeholder="Contoh: rizky2026"
              className="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
            />
          </div>

          <div>
            <label className="block text-xs font-semibold text-slate-700 mb-1">Email Kampus</label>
            <input
              type="email"
              required
              value={form.email}
              onChange={(e) => updateField('email', e.target.value)}
              placeholder="nama@upi.edu"
              className="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
            />
          </div>

          <div>
            <label className="block text-xs font-semibold text-slate-700 mb-1">NIM</label>
            <input
              type="text"
              required
              value={form.nim}
              onChange={(e) => updateField('nim', e.target.value)}
              placeholder="Contoh: 202601001"
              className="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
            />
          </div>

          <div>
            <label className="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
            <input
              type="text"
              required
              value={form.nama}
              onChange={(e) => updateField('nama', e.target.value)}
              placeholder="Nama sesuai KTM"
              className="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
            />
          </div>

          <div>
            <label className="block text-xs font-semibold text-slate-700 mb-1">Fakultas (UPI)</label>
            <select
              required
              value={fakultas}
              onChange={(e) => handleFakultasChange(e.target.value)}
              className="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"
            >
              <option value="">Select</option>
              {UPI_FAKULTAS_LIST.map((fak) => (
                <option key={fak} value={fak}>
                  {fak}
                </option>
              ))}
            </select>
          </div>

          <div>
            <label className="block text-xs font-semibold text-slate-700 mb-1">Program Studi (UPI)</label>
            <select
              required
              disabled={!fakultas}
              value={form.prodi}
              onChange={(e) => updateField('prodi', e.target.value)}
              className="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm disabled:bg-slate-100 disabled:text-slate-400"
            >
              <option value="">Select</option>
              {prodiOptions.map((p) => (
                <option key={p} value={p}>
                  {p}
                </option>
              ))}
            </select>
          </div>

          <div>
            <label className="block text-xs font-semibold text-slate-700 mb-1">No. Telepon / WA</label>
            <input
              type="text"
              required
              value={form.no_telp}
              onChange={(e) => updateField('no_telp', e.target.value)}
              placeholder="08xxxxxxxxxx"
              className="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
            />
          </div>

          <div>
            <label className="block text-xs font-semibold text-slate-700 mb-1">
              Password (minimal 6 karakter)
            </label>
            <input
              type="password"
              required
              minLength={6}
              value={form.password}
              onChange={(e) => updateField('password', e.target.value)}
              className="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
            />
          </div>

          <div className="sm:col-span-2 pt-2">
            <button
              type="submit"
              disabled={submitting}
              className="w-full rounded-lg bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 py-2.5 text-sm font-semibold text-white"
            >
              {submitting ? 'Mendaftarkan...' : 'Daftar Akun'}
            </button>
          </div>
        </form>

        <p className="mt-4 text-center text-sm text-slate-600">
          Sudah punya akun?{' '}
          <Link to="/login" className="font-semibold text-indigo-600 hover:underline">
            Login di sini
          </Link>
        </p>
      </div>
    </div>
  );
}
