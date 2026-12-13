import { useTema } from '../context/temaContextValue';

export default function TombolTema() {
  const { tema, toggleTema } = useTema();
  const isDark = tema === 'dark';

  return (
    <button
      type="button"
      onClick={toggleTema}
      title={isDark ? 'Pindah ke Light Mode' : 'Pindah ke Dark Mode'}
      className="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition-colors"
    >
      {isDark ? '☀️ Light' : '🌙 Dark'}
    </button>
  );
}
