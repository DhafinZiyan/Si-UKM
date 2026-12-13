import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { useAuth } from '../context/authContextValue';
import { apiFetch } from '../utils/api';
import InfoUkm from '../components/InfoUkm';
import TombolTema from '../components/TombolTema';

export default function GuestPage() {
  const { user } = useAuth();
  const [ukmList, setUkmList] = useState([]);
  const [kegiatanList, setKegiatanList] = useState([]);
  const [lombaList, setLombaList] = useState([]);
  const [kategoriFilter, setKategoriFilter] = useState('Semua');
  const [selectedUkmId, setSelectedUkmId] = useState(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    Promise.all([
      apiFetch('/api/public/ukm'),
      apiFetch('/api/public/kegiatan'),
      apiFetch('/api/public/lomba'),
    ])
      .then(([ukmRes, kgRes, lbRes]) => {
        setUkmList(ukmRes.data || []);
        setKegiatanList(kgRes.data || []);
        setLombaList(lbRes.data || []);
      })
      .catch((err) => setError(err.message))
      .finally(() => setLoading(false));
  }, []);

  const categories = ['Semua', ...new Set(ukmList.map((u) => u.kategori))];
  const filteredUkm =
    kategoriFilter === 'Semua'
      ? ukmList
      : ukmList.filter((u) => u.kategori === kategoriFilter);

  return (
    <div className="min-h-screen bg-slate-50">
      {/* Top Navbar */}
      <header className="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
          <div className="flex items-center gap-2.5">
            <div className="h-9 w-9 rounded-lg bg-indigo-600 text-white font-bold flex items-center justify-center text-sm">
              UKM
            </div>
            <div>
              <div className="font-bold text-slate-900 leading-tight">SI-UKM</div>
              <div className="text-[11px] text-slate-500">Sistem Informasi Unit Kegiatan Mahasiswa</div>
            </div>
          </div>

          <nav className="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
            <a href="#daftar-ukm" className="hover:text-indigo-600">Profil UKM</a>
            <a href="#jadwal-kegiatan" className="hover:text-indigo-600">Jadwal Kegiatan</a>
            <a href="#info-lomba" className="hover:text-indigo-600">Informasi Lomba</a>
          </nav>

          <div className="flex items-center gap-2.5">
            <TombolTema />
            {user ? (
              <Link
                to={`/${user.role}`}
                className="rounded-lg bg-indigo-600 hover:bg-indigo-700 px-4 py-2 text-sm font-semibold text-white"
              >
                Buka Dashboard ({user.role})
              </Link>
            ) : (
              <>
                <Link
                  to="/login"
                  className="rounded-lg border border-slate-300 bg-white hover:bg-slate-50 px-3.5 py-2 text-sm font-semibold text-slate-700"
                >
                  Login
                </Link>
                <Link
                  to="/register"
                  className="rounded-lg bg-indigo-600 hover:bg-indigo-700 px-3.5 py-2 text-sm font-semibold text-white"
                >
                  Register
                </Link>
              </>
            )}
          </div>
        </div>
      </header>

      {/* Hero Section */}
      <section className="bg-gradient-to-br from-indigo-700 via-indigo-600 to-sky-600 text-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
          <div className="max-w-2xl space-y-4">
            <span className="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-semibold tracking-wide">
              Portal Kemahasiswaan & Poin SKPI
            </span>
            <h1 className="text-3xl sm:text-4xl font-extrabold tracking-tight">
              Cari Informasi Unit Kegiatan Mahasiswa, Agenda Kampus & Peluang Lomba
            </h1>
            <p className="text-sm sm:text-base text-indigo-100 leading-relaxed">
              Temukan komunitas minat bakat, lihat struktur kepengurusan lengkap tiap UKM, pantau
              jadwal kegiatan terbuka, dan raih poin SKPI melalui keaktifan organisasi serta prestasi lomba.
            </p>
            <div className="pt-2 flex flex-wrap gap-3">
              <a
                href="#daftar-ukm"
                className="rounded-lg bg-white text-indigo-700 hover:bg-indigo-50 px-4 py-2.5 text-sm font-bold"
              >
                Lihat Informasi UKM
              </a>
              {!user && (
                <Link
                  to="/register"
                  className="rounded-lg border border-white/40 hover:bg-white/10 px-4 py-2.5 text-sm font-semibold text-white"
                >
                  Daftar Akun Mahasiswa
                </Link>
              )}
            </div>
          </div>
        </div>
      </section>

      <main className="max-w-7xl mx-auto px-4 sm:px-6 py-10 space-y-14">
        {error && (
          <div className="rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-700">
            Gagal memuat data dari server API (`http://localhost:3000`): {error}
          </div>
        )}

        {/* Section 1: Profil 12 UKM */}
        <section id="daftar-ukm" className="space-y-5">
          <div className="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
              <h2 className="text-2xl font-bold text-slate-900">Profil Unit Kegiatan Mahasiswa ({ukmList.length})</h2>
              <p className="text-sm text-slate-600">
                Klik kartu UKM untuk melihat deskripsi lengkap, dosen pembimbing, bagan struktur organisasi, dan daftar anggota.
              </p>
            </div>
            <div className="flex flex-wrap gap-2">
              {categories.map((cat) => (
                <button
                  key={cat}
                  onClick={() => setKategoriFilter(cat)}
                  className={`rounded-full px-3.5 py-1.5 text-xs font-semibold transition-colors ${kategoriFilter === cat
                      ? 'bg-indigo-600 text-white'
                      : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-100'
                    }`}
                >
                  {cat}
                </button>
              ))}
            </div>
          </div>

          {loading ? (
            <p className="text-sm text-slate-500">Memuat daftar UKM...</p>
          ) : (
            <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
              {filteredUkm.map((ukm) => (
                <button
                  key={ukm.id_ukm}
                  type="button"
                  onClick={() => setSelectedUkmId(ukm.id_ukm)}
                  className="text-left rounded-2xl bg-white border border-slate-200 p-5 shadow-xs hover:shadow-md hover:border-indigo-300 transition-all flex flex-col justify-between"
                >
                  <div>
                    <div className="flex items-center justify-between gap-2 mb-2">
                      <span className="inline-block rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 px-2.5 py-0.5 text-xs font-semibold">
                        {ukm.kategori}
                      </span>
                      <span className="text-xs font-medium text-slate-500">
                        {ukm.jumlah_anggota} anggota aktif
                      </span>
                    </div>
                    <h3 className="text-base font-bold text-slate-900">{ukm.nama_ukm}</h3>
                    <p className="text-sm text-slate-600 mt-1.5 line-clamp-3">{ukm.deskripsi}</p>
                  </div>

                  <div className="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span className="text-slate-500 truncate pr-2">
                      Pembina: <strong className="text-slate-700">{ukm.nama_dosen}</strong>
                    </span>
                    <span className="font-semibold text-indigo-600 shrink-0">Detail & Struktur →</span>
                  </div>
                </button>
              ))}
            </div>
          )}
        </section>

        {/* Section 2: Jadwal Kegiatan Terbuka */}
        <section id="jadwal-kegiatan" className="space-y-4">
          <div>
            <h2 className="text-2xl font-bold text-slate-900">Jadwal Kegiatan UKM Terbuka</h2>
            <p className="text-sm text-slate-600">Agenda kegiatan terbaru dari seluruh UKM di kampus.</p>
          </div>
          <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            {kegiatanList.map((kg) => (
              <div key={kg.id_kegiatan} className="rounded-xl bg-white border border-slate-200 p-4 shadow-xs">
                <div className="flex items-center justify-between text-xs mb-1.5">
                  <span className="font-semibold text-indigo-600">{kg.nama_ukm}</span>
                  <span className="rounded bg-slate-100 px-2 py-0.5 font-mono text-slate-700">{kg.tanggal}</span>
                </div>
                <h3 className="font-bold text-slate-900 text-sm">{kg.nama_kegiatan}</h3>
                <p className="text-xs text-slate-500 mt-1">Lokasi: {kg.lokasi}</p>
                <p className="text-xs text-slate-600 mt-2 line-clamp-2">{kg.deskripsi}</p>
              </div>
            ))}
          </div>
        </section>

        {/* Section 3: Info Lomba Terkini */}
        <section id="info-lomba" className="space-y-4">
          <div>
            <h2 className="text-2xl font-bold text-slate-900">Informasi Lomba Terkini</h2>
            <p className="text-sm text-slate-600">Daftar kompetisi eksternal beserta rekomendasi UKM terkait.</p>
          </div>
          <div className="grid gap-4 md:grid-cols-2">
            {lombaList.map((lb) => (
              <div key={lb.id_lomba} className="rounded-xl bg-white border border-slate-200 p-5 shadow-xs flex flex-col justify-between gap-3">
                <div>
                  <div className="flex items-start justify-between gap-3">
                    <h3 className="font-bold text-slate-900">{lb.nama_lomba}</h3>
                    <span className="shrink-0 rounded-full bg-amber-50 border border-amber-200 px-2.5 py-0.5 text-xs font-semibold text-amber-800">
                      Tenggat: {lb.tenggat_daftar}
                    </span>
                  </div>
                  <p className="text-xs text-slate-600 mt-1">Penyelenggara: {lb.penyelenggara}</p>
                  {lb.rekomendasi_ukm?.length > 0 && (
                    <div className="mt-3 flex flex-wrap gap-1.5">
                      {lb.rekomendasi_ukm.map((namaUkm) => (
                        <span
                          key={namaUkm}
                          className="rounded-md bg-teal-50 border border-teal-200 px-2 py-0.5 text-[11px] font-medium text-teal-800"
                        >
                          {namaUkm}
                        </span>
                      ))}
                    </div>
                  )}
                </div>
                <div className="pt-2 border-t border-slate-100 flex items-center justify-between text-xs">
                  <span className="text-slate-400">Info oleh: @{lb.diposting_oleh}</span>
                  <a
                    href={lb.tautan}
                    target="_blank"
                    rel="noreferrer"
                    className="font-semibold text-indigo-600 hover:underline"
                  >
                    Buka Tautan Lomba ↗
                  </a>
                </div>
              </div>
            ))}
          </div>
        </section>
      </main>

      <InfoUkm idUkm={selectedUkmId} onTutup={() => setSelectedUkmId(null)} />
    </div>
  );
}
