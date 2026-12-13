import { useEffect, useState } from 'react';
import { Outlet } from 'react-router-dom';
import TataLetak from '../../components/TataLetak';
import { apiFetch } from '../../utils/api';

export default function MahasiswaLayout() {
  const [ukmPengurus, setUkmPengurus] = useState([]);

  useEffect(() => {
    apiFetch('/api/mahasiswa/dashboard')
      .then((res) => setUkmPengurus(res.data?.ukm_pengurus || []))
      .catch(() => setUkmPengurus([]));
  }, []);

  const navSections = [
    {
      label: 'Menu Mahasiswa',
      items: [
        { to: '/mahasiswa', label: 'Dashboard & Poin SKPI', end: true },
        { to: '/mahasiswa/ukm', label: 'Daftar 12 UKM' },
        { to: '/mahasiswa/partisipasi', label: 'Klaim Partisipasi SKPI' },
      ],
    },
  ];

  if (ukmPengurus.length > 0) {
    navSections.push({
      label: `Pengurus UKM (${ukmPengurus.length})`,
      items: [
        { to: '/mahasiswa/pengurus/keanggotaan', label: 'Anggota & Struktur UKM' },
        { to: '/mahasiswa/pengurus/kegiatan', label: 'Kelola Kegiatan UKM' },
        { to: '/mahasiswa/pengurus/verifikasi', label: 'Verifikasi SKPI (Tahap 1)' },
      ],
    });
  }

  return (
    <TataLetak
      judul="Portal Mahasiswa"
      subjudul={
        ukmPengurus.length > 0
          ? `Aktif sebagai Pengurus di: ${ukmPengurus.map((u) => `${u.nama_ukm} (${u.jabatan})`).join(', ')}`
          : 'Daftar UKM, pantau agenda, dan ajukan poin SKPI kegiatan/lomba'
      }
      menu={navSections}
    >
      <Outlet />
    </TataLetak>
  );
}
