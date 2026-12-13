import { Outlet } from 'react-router-dom';
import TataLetak from '../../components/TataLetak';

const DOSEN_NAV = [
  {
    label: 'Dosen Pembimbing',
    items: [
      { to: '/dosen/ukm', label: 'UKM Bimbingan & Anggota' },
      { to: '/dosen/validasi', label: 'Validasi Akhir SKPI' },
    ],
  },
];

export default function DosenLayout() {
  return (
    <TataLetak
      judul="Portal Dosen Pembimbing"
      subjudul="Pantau struktur organisasi UKM bimbingan dan sahkan poin SKPI mahasiswa"
      menu={DOSEN_NAV}
    >
      <Outlet />
    </TataLetak>
  );
}
