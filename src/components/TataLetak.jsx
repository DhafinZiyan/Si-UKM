import { useState } from 'react';
import { Link, NavLink, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/authContextValue';
import LabelStatus from './LabelStatus';
import TombolTema from './TombolTema';

export default function TataLetak({ judul, subjudul, menu, children }) {
  const { user, logout } = useAuth();
  const navigasi = useNavigate();
  const [bukaMenu, setBukaMenu] = useState(false);
  const [tampilSidebar, setTampilSidebar] = useState(true);

  const namaTampil = user?.profile?.nama || user?.username || 'Pengguna';

  return (
    <div className="min-h-screen bg-slate-50 flex">
      {bukaMenu && (
        <div className="fixed inset-0 z-30 bg-slate-900/50 lg:hidden" onClick={() => setBukaMenu(false)} />
      )}

      <aside
        className={`fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-100 flex flex-col transition-transform ${
          bukaMenu ? 'translate-x-0' : '-translate-x-full'
        } ${tampilSidebar ? 'lg:static lg:translate-x-0' : 'lg:hidden'}`}
      >
        <div className="flex items-center justify-between px-5 py-4 border-b border-slate-800">
          <Link to="/" className="flex items-center gap-2.5">
            <span className="h-8 w-8 rounded-lg bg-indigo-500 flex items-center justify-center font-bold text-xs">UKM</span>
            <span className="font-bold text-sm">SI-UKM</span>
          </Link>
          <button
            type="button"
            title="Sembunyikan sidebar"
            onClick={() => {
              setBukaMenu(false);
              setTampilSidebar(false);
            }}
            className="text-slate-400 hover:text-white text-sm"
          >
            ✕
          </button>
        </div>

        <div className="px-5 py-3.5 border-b border-slate-800 bg-slate-800/40">
          <div className="font-semibold text-sm truncate">{namaTampil}</div>
          <div className="mt-1 flex items-center gap-2">
            <LabelStatus nilai={user?.role} />
            <span className="text-xs text-slate-400 truncate">@{user?.username}</span>
          </div>
        </div>

        <nav className="flex-1 overflow-y-auto px-3 py-4 space-y-4">
          {menu.map((grup) => (
            <div key={grup.label}>
              <div className="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                {grup.label}
              </div>
              <div className="space-y-1">
                {grup.items.map((item) => (
                  <NavLink
                    key={item.to}
                    to={item.to}
                    end={item.end}
                    onClick={() => setBukaMenu(false)}
                    className={({ isActive }) =>
                      `block rounded-lg px-3 py-2 text-sm font-medium ${
                        isActive ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800'
                      }`
                    }
                  >
                    {item.label}
                  </NavLink>
                ))}
              </div>
            </div>
          ))}
        </nav>

        <div className="p-4 border-t border-slate-800 space-y-2">
          <Link to="/" className="block rounded-lg border border-slate-700 py-2 text-center text-xs text-slate-300 hover:bg-slate-800">
            Beranda Publik
          </Link>
          <button
            onClick={() => { logout(); navigasi('/login'); }}
            className="w-full rounded-lg bg-rose-600 hover:bg-rose-700 py-2 text-xs font-semibold text-white"
          >
            Keluar
          </button>
        </div>
      </aside>

      <div className="flex-1 flex flex-col min-w-0">
        <header className="sticky top-0 z-20 bg-white border-b border-slate-200 px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
          <div className="flex items-center gap-3 min-w-0">
            <button
              type="button"
              onClick={() => setBukaMenu(true)}
              className="lg:hidden rounded-lg border border-slate-300 px-2.5 py-1 text-sm"
            >
              ☰
            </button>
            <button
              type="button"
              onClick={() => setTampilSidebar((v) => !v)}
              title={tampilSidebar ? 'Sembunyikan sidebar' : 'Tampilkan sidebar'}
              className="hidden lg:inline-flex items-center gap-1.5 rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100"
            >
              ☰ {tampilSidebar ? 'Tutup Menu' : 'Buka Menu'}
            </button>
            <div className="min-w-0">
              <h1 className="text-lg font-bold text-slate-900 truncate">{judul}</h1>
              {subjudul && <p className="text-xs text-slate-500 truncate">{subjudul}</p>}
            </div>
          </div>
          <TombolTema />
        </header>
        <main className="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto">{children}</main>
      </div>
    </div>
  );
}
