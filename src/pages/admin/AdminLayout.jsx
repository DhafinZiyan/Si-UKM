import { Outlet } from 'react-router-dom';
import TataLetak from '../../components/TataLetak';

const ADMIN_NAV = [
  {
    label: 'Manajemen Master Data',
    items: [
      { to: '/admin/users', label: 'Data User (Admin/Dosen/Mhs)' },
      { to: '/admin/ukm', label: 'Data UKM & Pembimbing' },
      { to: '/admin/lomba', label: 'Info Lomba & Rekomendasi' },
    ],
  },
];

export default function AdminLayout() {
  return (
    <TataLetak
      judul="Panel Administrator"
      subjudul="Kelola data pengguna, 12 UKM, dosen pembimbing, dan informasi lomba"
      menu={ADMIN_NAV}
    >
      <Outlet />
    </TataLetak>
  );
}
