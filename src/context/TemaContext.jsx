import { useEffect, useState } from 'react';
import { TemaContext } from './temaContextValue';

const TEMA_KEY = 'si_ukm_tema';

export function TemaProvider({ children }) {
  const [tema, setTema] = useState(() => localStorage.getItem(TEMA_KEY) || 'light');

  useEffect(() => {
    document.documentElement.classList.toggle('dark', tema === 'dark');
    localStorage.setItem(TEMA_KEY, tema);
  }, [tema]);

  function toggleTema() {
    setTema((prev) => (prev === 'dark' ? 'light' : 'dark'));
  }

  return (
    <TemaContext.Provider value={{ tema, toggleTema }}>
      {children}
    </TemaContext.Provider>
  );
}
