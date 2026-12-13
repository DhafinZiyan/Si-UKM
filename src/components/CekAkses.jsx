import { Navigate } from 'react-router-dom';
import { useAuth } from '../context/authContextValue';

export default function CekAkses({ peranDiizinkan, children }) {
  const { user, loading } = useAuth();

  if (loading) {
    return <div className="min-h-screen flex items-center justify-center text-sm text-slate-500">Memeriksa sesi...</div>;
  }
  if (!user) return <Navigate to="/login" replace />;
  if (peranDiizinkan && !peranDiizinkan.includes(user.role)) return <Navigate to={`/${user.role}`} replace />;

  return children;
}
