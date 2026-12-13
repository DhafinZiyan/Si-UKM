import { useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/authContextValue';
import TombolTema from '../components/TombolTema';

export default function LoginPage() {
  const { login } = useAuth();
  const navigate = useNavigate();
  const [identifier, setIdentifier] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [submitting, setSubmitting] = useState(false);

  async function handleSubmit(e) {
    e.preventDefault();
    setError('');
    setSubmitting(true);
    try {
      const user = await login(identifier, password);
      navigate(`/${user.role}`);
    } catch (err) {
      setError(err.message);
    } finally {
      setSubmitting(false);
    }
  }

  function fillDemo(user, pass) {
    setIdentifier(user);
    setPassword(pass);
  }

  return (
    <div className="min-h-screen bg-slate-100 flex items-center justify-center p-4">
      <div className="w-full max-w-md space-y-5">
        <div className="rounded-2xl bg-white border border-slate-200 p-7 shadow-sm">
          <div className="mb-6">
            <div className="flex items-center justify-between gap-2">
              <Link to="/" className="text-xs font-semibold text-indigo-600 hover:underline">
                Kembali ke Beranda
              </Link>
              <TombolTema />
            </div>
            <h1 className="text-2xl font-bold text-slate-900 mt-2">Login SI-UKM</h1>
            <p className="text-sm text-slate-500">
              Masuk sebagai Admin, Dosen Pembimbing, atau Mahasiswa / Pengurus UKM.
            </p>
          </div>

          {error && (
            <div className="mb-4 rounded-lg bg-rose-50 border border-rose-200 p-3 text-sm text-rose-700">
              {error}
            </div>
          )}

          <form onSubmit={handleSubmit} className="space-y-4">
            <div>
              <label className="block text-sm font-medium text-slate-700 mb-1">
                Username atau Email
              </label>
              <input
                type="text"
                required
                value={identifier}
                onChange={(e) => setIdentifier(e.target.value)}
                placeholder="Contoh: admin / siti.aminah / aditya.pratama"
                className="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
              />
            </div>

            <div>
              <label className="block text-sm font-medium text-slate-700 mb-1">Password</label>
              <input
                type="password"
                required
                value={password}
                onChange={(e) => setPassword(e.target.value)}
                placeholder="Masukkan password"
                className="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
              />
            </div>

            <button
              type="submit"
              disabled={submitting}
              className="w-full rounded-lg bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60 py-2.5 text-sm font-semibold text-white transition-colors"
            >
              {submitting ? 'Memproses...' : 'Masuk'}
            </button>
          </form>

          <p className="mt-5 text-center text-sm text-slate-600">
            Mahasiswa baru belum punya akun?{' '}
            <Link to="/register" className="font-semibold text-indigo-600 hover:underline">
              Register di sini
            </Link>
          </p>
        </div>

        {/* Helper akun dummy localhost */}
        <div className="rounded-xl bg-white border border-slate-200 p-4 text-xs text-slate-600 space-y-2">
          <div className="font-bold text-slate-800">Akun Dummy Testing Localhost (password semua: 123456):</div>
          <div className="flex flex-wrap gap-2">
            <button
              type="button"
              onClick={() => fillDemo('admin', '123456')}
              className="rounded-md bg-indigo-50 border border-indigo-200 px-2.5 py-1 font-medium text-indigo-700 hover:bg-indigo-100"
            >
              Admin (admin)
            </button>
            <button
              type="button"
              onClick={() => fillDemo('siti.aminah', '123456')}
              className="rounded-md bg-teal-50 border border-teal-200 px-2.5 py-1 font-medium text-teal-700 hover:bg-teal-100"
            >
              Dosen (siti.aminah)
            </button>
            <button
              type="button"
              onClick={() => fillDemo('aditya.pratama', '123456')}
              className="rounded-md bg-sky-50 border border-sky-200 px-2.5 py-1 font-medium text-sky-700 hover:bg-sky-100"
            >
              Ketua UKM (aditya.pratama)
            </button>
            <button
              type="button"
              onClick={() => fillDemo('raka.nugroho', '123456')}
              className="rounded-md bg-slate-100 border border-slate-200 px-2.5 py-1 font-medium text-slate-700 hover:bg-slate-200"
            >
              Mahasiswa Biasa (raka.nugroho)
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}
