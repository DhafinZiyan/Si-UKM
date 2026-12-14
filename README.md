# SI-UKM UPI (Sistem Informasi Unit Kegiatan Mahasiswa)

**SI-UKM UPI** adalah portal web untuk pengelolaan informasi Unit Kegiatan Mahasiswa (UKM), keanggotaan mahasiswa, agenda kegiatan kampus, informasi lomba, serta pengajuan dan validasi poin SKPI di lingkungan Universitas Pendidikan Indonesia (UPI).

---

## Fitur Utama

### 1. Halaman Publik (`/`, `/ukm/{id}`)
- **Profil UKM UPI**: Filter kategori langsung tanpa muat ulang halaman, navigasi kartu UKM, serta modal dan halaman detail lengkap (deskripsi organisasi, dosen pembimbing, struktur kepengurusan, daftar anggota aktif yang dapat dicari, agenda kegiatan, dan rekomendasi lomba).
- **Jadwal Kegiatan & Informasi Lomba**: Daftar kegiatan terbuka dari tiap UKM dan kompetisi eksternal lengkap dengan tenggat pendaftaran, tautan eksternal, dan rekomendasi UKM terkait.
- **Informasi Lomba**: Informasi lomba yang akan datang yang dapat diikuti oleh mahasiswa.

### 2. Autentikasi (`/login`, `/register`, `/logout`)
- **Login Multi-Role**: Masuk menggunakan username atau email untuk role `admin`, `dosen`, dan `mahasiswa` (termasuk pengurus UKM).
- **Registrasi Mahasiswa**: Pendaftaran mandiri khusus mahasiswa dengan validasi email kampus `@upi.edu`.

### 3. Panel Mahasiswa & Pengurus UKM (`/mahasiswa/*`)
- **Dashboard Mahasiswa**: Ringkasan total poin SKPI valid, status pengajuan klaim, daftar keanggotaan UKM, jadwal kegiatan UKM diikuti, dan rekomendasi lomba.
- **Pendaftaran UKM**: Jelajahi daftar UKM dan ajukan keanggotaan 
- **Klaim Partisipasi SKPI**: Ajukan klaim berdasarkan Kegiatan UKM aktif atau Lomba Eksternal, isi peran, dan unggah file sertifikat (PDF, JPG, JPEG, PNG maks 5 MB). 
- **Panel Pengurus UKM** *(otomatis tersedia untuk mahasiswa dengan jabatan pengurus selain Anggota Biasa)*:
  - **Anggota & Struktur UKM**: Terima atau tolak pendaftar, atur jabatan struktur organisasi, serta filter UKM dan cari anggota secara langsung.
  - **Kelola Kegiatan UKM**: Tambah, ubah, dan hapus agenda kegiatan UKM yang dikelola.
  - **Verifikasi SKPI (Tahap 1)**: Periksa sertifikat unggahan dan setujui klaim berstatus `pending` menjadi `diverifikasi`.
- **Profil Saya (`/mahasiswa/profil`)**: Perbarui data akun, NIM 7 angka, Fakultas/Prodi, dan password.

### 4. Panel Dosen Pembimbing (`/dosen/*`)
- **UKM Bimbingan & Anggota**: Pantau UKM yang dibimbing beserta susunan pengurus inti dan daftar lengkap anggota aktif.
- **Validasi Akhir SKPI**: Tinjau sertifikat unggahan mahasiswa pada klaim berstatus `diverifikasi`, tetapkan bobot poin SKPI (`1` sampai `100`), dan sahkan menjadi `valid`.
- **Profil Saya (`/dosen/profil`)**: Perbarui data akun, NIP, kontak, dan password.

### 5. Panel Admin (`/admin/*`)
- **Data User**: Tambah user baru (`Admin`, `Dosen`, atau `Mahasiswa` dengan pilihan Fakultas dan Program Studi), filter role dan cari user secara langsung, serta hapus user.
- **Data UKM & Pembimbing**: Tambah, edit, dan hapus data UKM serta pilih dosen pembimbing melalui daftar kartu yang dapat dicari.
- **Info Lomba & Rekomendasi UKM**: Tambah, edit, dan hapus informasi lomba serta tandai UKM rekomendasi.
- **Profil Saya (`/admin/profil`)**: Kelola data profil akun admin.
