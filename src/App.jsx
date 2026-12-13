import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import CekAkses from './components/CekAkses';
import { AuthProvider } from './context/AuthContext';
import { TemaProvider } from './context/TemaContext';
import GuestPage from './pages/GuestPage';
import LoginPage from './pages/LoginPage';
import RegisterPage from './pages/RegisterPage';
import AdminLayout from './pages/admin/AdminLayout';
import AdminLombaPage from './pages/admin/AdminLombaPage';
import AdminUkmPage from './pages/admin/AdminUkmPage';
import AdminUsersPage from './pages/admin/AdminUsersPage';
import DosenLayout from './pages/dosen/DosenLayout';
import DosenUkmPage from './pages/dosen/DosenUkmPage';
import DosenValidasiPage from './pages/dosen/DosenValidasiPage';
import MahasiswaDashboardPage from './pages/mahasiswa/MahasiswaDashboardPage';
import MahasiswaLayout from './pages/mahasiswa/MahasiswaLayout';
import MahasiswaPartisipasiPage from './pages/mahasiswa/MahasiswaPartisipasiPage';
import MahasiswaUkmPage from './pages/mahasiswa/MahasiswaUkmPage';
import PengurusKeanggotaanPage from './pages/mahasiswa/PengurusKeanggotaanPage';
import PengurusKegiatanPage from './pages/mahasiswa/PengurusKegiatanPage';
import PengurusVerifikasiPage from './pages/mahasiswa/PengurusVerifikasiPage';

export default function App() {
  return (
    <TemaProvider>
      <AuthProvider>
        <BrowserRouter>
        <Routes>
          {/* Guest & Auth Routes */}
          <Route path="/" element={<GuestPage />} />
          <Route path="/login" element={<LoginPage />} />
          <Route path="/register" element={<RegisterPage />} />

          {/* Admin Routes */}
          <Route
            path="/admin"
            element={
              <CekAkses peranDiizinkan={['admin']}>
                <AdminLayout />
              </CekAkses>
            }
          >
            <Route index element={<Navigate to="/admin/users" replace />} />
            <Route path="users" element={<AdminUsersPage />} />
            <Route path="ukm" element={<AdminUkmPage />} />
            <Route path="lomba" element={<AdminLombaPage />} />
          </Route>

          {/* Mahasiswa & Pengurus UKM Routes */}
          <Route
            path="/mahasiswa"
            element={
              <CekAkses peranDiizinkan={['mahasiswa']}>
                <MahasiswaLayout />
              </CekAkses>
            }
          >
            <Route index element={<MahasiswaDashboardPage />} />
            <Route path="ukm" element={<MahasiswaUkmPage />} />
            <Route path="partisipasi" element={<MahasiswaPartisipasiPage />} />
            <Route path="pengurus/keanggotaan" element={<PengurusKeanggotaanPage />} />
            <Route path="pengurus/kegiatan" element={<PengurusKegiatanPage />} />
            <Route path="pengurus/verifikasi" element={<PengurusVerifikasiPage />} />
          </Route>

          {/* Dosen Pembimbing Routes */}
          <Route
            path="/dosen"
            element={
              <CekAkses peranDiizinkan={['dosen']}>
                <DosenLayout />
              </CekAkses>
            }
          >
            <Route index element={<Navigate to="/dosen/ukm" replace />} />
            <Route path="ukm" element={<DosenUkmPage />} />
            <Route path="validasi" element={<DosenValidasiPage />} />
          </Route>

          {/* Fallback */}
          <Route path="*" element={<Navigate to="/" replace />} />
        </Routes>
      </BrowserRouter>
      </AuthProvider>
    </TemaProvider>
  );
}
