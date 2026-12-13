import { createContext, useContext } from 'react';

export const TemaContext = createContext(null);

export function useTema() {
  const ctx = useContext(TemaContext);
  if (!ctx) throw new Error('useTema harus digunakan di dalam TemaProvider');
  return ctx;
}
