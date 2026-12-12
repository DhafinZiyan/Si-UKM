import { useEffect, useState } from 'react';
import {
  apiFetch,
  clearAuthStorage,
  getStoredToken,
  getStoredUser,
  setAuthStorage,
} from '../utils/api';
import { AuthContext } from './authContextValue';

export function AuthProvider({ children }) {
  const [user, setUser] = useState(() => getStoredUser());
  const [loading, setLoading] = useState(() => Boolean(getStoredToken()));

  useEffect(() => {
    const token = getStoredToken();
    if (!token) return;

    let active = true;
    apiFetch('/api/me')
      .then((res) => {
        if (!active) return;
        setUser(res.user);
        setAuthStorage(token, res.user);
      })
      .catch(() => {
        if (!active) return;
        clearAuthStorage();
        setUser(null);
      })
      .finally(() => {
        if (active) setLoading(false);
      });

    return () => {
      active = false;
    };
  }, []);

  async function login(identifier, password) {
    const res = await apiFetch('/api/login', {
      method: 'POST',
      body: JSON.stringify({ identifier, password }),
    });
    setAuthStorage(res.token, res.user);
    setUser(res.user);
    return res.user;
  }

  async function register(formData) {
    const res = await apiFetch('/api/register', {
      method: 'POST',
      body: JSON.stringify(formData),
    });
    setAuthStorage(res.token, res.user);
    setUser(res.user);
    return res.user;
  }

  function logout() {
    clearAuthStorage();
    setUser(null);
  }

  return (
    <AuthContext.Provider value={{ user, loading, login, register, logout }}>
      {children}
    </AuthContext.Provider>
  );
}
