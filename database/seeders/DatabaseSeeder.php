<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Dosen;
use App\Models\Kegiatan;
use App\Models\Keanggotaan;
use App\Models\Lomba;
use App\Models\Mahasiswa;
use App\Models\Partisipasi;
use App\Models\Ukm;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Partisipasi::truncate();
        DB::table('detail_lomba_ukm')->truncate();
        Lomba::truncate();
        Kegiatan::truncate();
        Keanggotaan::truncate();
        Ukm::truncate();
        Mahasiswa::truncate();
        Dosen::truncate();
        Admin::truncate();
        User::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $passwordHash = Hash::make('123456');

        // 1. Admin
        $adminUser = User::create([
            'username' => 'admin',
            'email' => 'admin@siukm.ac.id',
            'password' => $passwordHash,
            'role' => 'admin',
        ]);
        Admin::create([
            'id_user' => $adminUser->id_user,
            'nama' => 'Drs. Hendra Wijaya, M.Kom.',
            'no_telp' => '081122334455',
        ]);

        // 2. Dosen Pembimbing
        $dosenData = [
            ['username' => 'budi.santoso', 'email' => 'budi.santoso@upi.edu', 'nip' => '197804122005011001', 'nama' => 'Dr. Budi Santoso, M.T.', 'no_telp' => '081210001001'],
            ['username' => 'siti.aminah', 'email' => 'siti.aminah@upi.edu', 'nip' => '198109232008012002', 'nama' => 'Siti Aminah, M.Kom.', 'no_telp' => '081210001002'],
            ['username' => 'andi.rahman', 'email' => 'andi.rahman@upi.edu', 'nip' => '197512052003121003', 'nama' => 'Dr. Andi Rahman, M.Si.', 'no_telp' => '081210001003'],
            ['username' => 'ratna.dewi', 'email' => 'ratna.dewi@upi.edu', 'nip' => '198406172010122004', 'nama' => 'Ratna Dewi, M.Pd.', 'no_telp' => '081210001004'],
            ['username' => 'wahyu.kurniawan', 'email' => 'wahyu.kurniawan@upi.edu', 'nip' => '198002142006041005', 'nama' => 'Wahyu Kurniawan, M.M.', 'no_telp' => '081210001005'],
            ['username' => 'dian.anggraini', 'email' => 'dian.anggraini@upi.edu', 'nip' => '198711302014042006', 'nama' => 'Dian Anggraini, M.Sn.', 'no_telp' => '081210001006'],
        ];

        $dosens = [];
        $dosenUsers = [];
        foreach ($dosenData as $d) {
            $u = User::create([
                'username' => $d['username'],
                'email' => $d['email'],
                'password' => $passwordHash,
                'role' => 'dosen',
            ]);
            $dosenUsers[] = $u;
            $dosens[] = Dosen::create([
                'id_user' => $u->id_user,
                'nip' => $d['nip'],
                'nama' => $d['nama'],
                'no_telp' => $d['no_telp'],
            ]);
        }

        // 3. 100 Mahasiswa dummy (prodi UPI)
        $firstNames = [
            'Aditya', 'Bima', 'Cahya', 'Dina', 'Eka',
            'Fajar', 'Gita', 'Hafiz', 'Intan', 'Joko',
            'Kartika', 'Lutfi', 'Maya', 'Naufal', 'Putri',
            'Raka', 'Salsa', 'Tariq', 'Vina', 'Zaki',
        ];
        $lastNames = [
            'Pratama', 'Saputra', 'Wijaya', 'Lestari', 'Kusuma',
            'Nugroho', 'Ramadhani', 'Hidayat', 'Permata', 'Santoso',
        ];
        $prodiList = [
            'Ilmu Komputer',
            'Pendidikan Ilmu Komputer',
            'Pendidikan Matematika',
            'Teknik Sipil',
            'Teknik Elektro',
            'Manajemen',
            'Akuntansi',
            'Ilmu Komunikasi',
            'Psikologi',
            'Pendidikan Guru Sekolah Dasar (PGSD)',
            'Pendidikan Bahasa Inggris',
            'Pendidikan Bahasa Sunda',
            'Pendidikan Kepelatihan Olahraga',
            'Desain Komunikasi Visual',
            'Pendidikan Seni Tari',
        ];

        $mahasiswas = [];
        for ($i = 0; $i < 100; $i++) {
            $numStr = str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT);
            $first = $firstNames[$i % count($firstNames)];
            $last = $lastNames[(intdiv($i, count($firstNames)) + ($i % count($lastNames))) % count($lastNames)];
            $nama = "$first $last";
            $slug = strtolower("$first.$last");

            $prodiIdx = $i % count($prodiList);
            $prodi = $prodiList[$prodiIdx];
            $angkatan = str_pad((string) (22 + ($i % 4)), 2, '0', STR_PAD_LEFT);
            $nim = $angkatan . str_pad((string) ($prodiIdx + 1), 2, '0', STR_PAD_LEFT) . $numStr;
            $noTelp = '0852' . substr((string) (10000000 + $i * 137), 0, 8);

            $u = User::create([
                'username' => $slug,
                'email' => "$slug@upi.edu",
                'password' => $passwordHash,
                'role' => 'mahasiswa',
            ]);
            $mahasiswas[] = Mahasiswa::create([
                'id_user' => $u->id_user,
                'nim' => $nim,
                'nama' => $nama,
                'prodi' => $prodi,
                'no_telp' => $noTelp,
            ]);
        }

        // 4. 12 UKM UPI
        $ukmData = [
            ['nama_ukm' => 'LEPPIM UPI', 'kategori' => 'Penalaran/Keilmiahan', 'deskripsi' => 'Lembaga Pengembangan dan Pengkajian Intelektual Mahasiswa UPI yang berfokus pada riset, karya tulis ilmiah, dan inovasi teknologi.', 'dosenIdx' => 1],
            ['nama_ukm' => 'UKSK UPI', 'kategori' => 'Penalaran/Kemasyarakatan', 'deskripsi' => 'Unit Kegiatan Studi Kemasyarakatan UPI yang bergerak di bidang kajian sosial kritis, diskusi publik, dan pengabdian masyarakat.', 'dosenIdx' => 1],
            ['nama_ukm' => 'UKM Bulu Tangkis UPI', 'kategori' => 'Olahraga', 'deskripsi' => 'Unit kegiatan mahasiswa cabang bulu tangkis UPI untuk pembinaan atlet mahasiswa dan kejuaraan antaruniversitas.', 'dosenIdx' => 0],
            ['nama_ukm' => 'UKM Sepakbola & Futsal UPI', 'kategori' => 'Olahraga', 'deskripsi' => 'Pembinaan tim sepakbola dan futsal mahasiswa UPI serta penyelenggara turnamen olahraga Bumi Siliwangi.', 'dosenIdx' => 0],
            ['nama_ukm' => 'UKM Bola Basket UPI', 'kategori' => 'Olahraga', 'deskripsi' => 'Komunitas bola basket mahasiswa UPI dengan latihan rutin di Gymnasium UPI dan partisipasi liga basket regional.', 'dosenIdx' => 2],
            ['nama_ukm' => 'PSM UPI (Paduan Suara Mahasiswa)', 'kategori' => 'Seni & Budaya', 'deskripsi' => 'Paduan Suara Mahasiswa Universitas Pendidikan Indonesia yang tampil di upacara resmi universitas serta festival paduan suara nasional dan internasional.', 'dosenIdx' => 5],
            ['nama_ukm' => 'KABUMI UPI', 'kategori' => 'Seni & Budaya', 'deskripsi' => 'Keluarga Besar Bumi Siliwangi UPI sebagai wadah pelestarian seni tradisi Sunda, angklung, gamelan, tari, dan teater budaya.', 'dosenIdx' => 5],
            ['nama_ukm' => 'KOPMA Bumi Siliwangi UPI', 'kategori' => 'Kewirausahaan', 'deskripsi' => 'Koperasi Mahasiswa Bumi Siliwangi UPI untuk pengembangan jiwa kewirausahaan, koperasi kampus, dan inkubasi bisnis mahasiswa.', 'dosenIdx' => 4],
            ['nama_ukm' => 'UKDM UPI', 'kategori' => 'Kerohanian', 'deskripsi' => "Unit Kegiatan Da'wah Mahasiswa UPI untuk pembinaan keislaman, mentoring mahasiswa baru, dan aksi sosial kemasyarakatan.", 'dosenIdx' => 3],
            ['nama_ukm' => 'PMK UPI', 'kategori' => 'Kerohanian', 'deskripsi' => 'Persekutuan Mahasiswa Kristen UPI untuk pembinaan iman, persekutuan doa, dan pelayanan sosial kemanusiaan.', 'dosenIdx' => 3],
            ['nama_ukm' => 'Mahacita UPI', 'kategori' => 'Pecinta Alam', 'deskripsi' => 'Mahasiswa Pencinta Alam Universitas Pendidikan Indonesia di bidang pendakian gunung, panjat tebing, konservasi alam, dan tim SAR.', 'dosenIdx' => 2],
            ['nama_ukm' => 'UPM UPI (Unit Penerbitan Mahasiswa)', 'kategori' => 'Media & Jurnalistik', 'deskripsi' => 'Pers mahasiswa resmi UPI yang bergerak di bidang jurnalistik kampus, fotografi dokumenter, dan penerbitan media mahasiswa.', 'dosenIdx' => 4],
        ];

        $ukms = [];
        foreach ($ukmData as $u) {
            $ukms[] = Ukm::create([
                'id_dosen' => $dosens[$u['dosenIdx']]->id_dosen,
                'nama_ukm' => $u['nama_ukm'],
                'kategori' => $u['kategori'],
                'deskripsi' => $u['deskripsi'],
            ]);
        }

        // 5. Keanggotaan (20-25 aktif per UKM + struktur pengurus)
        $jabatanPengurus = [
            'Ketua Umum',
            'Wakil Ketua',
            'Sekretaris',
            'Bendahara',
            'Koordinator Divisi Acara',
            'Koordinator Divisi Humas',
            'Koordinator Divisi Kaderisasi',
        ];
        $ketuaByUkm = [];

        foreach ($ukms as $uIdx => $ukm) {
            $activeCount = 20 + ($uIdx % 6);
            $startOffset = ($uIdx * 8) % 100;
            $ketuaMhs = $mahasiswas[$startOffset];
            $ketuaByUkm[$ukm->id_ukm] = $ketuaMhs->id_mahasiswa;

            for ($k = 0; $k < $activeCount; $k++) {
                $mhs = $mahasiswas[($startOffset + $k) % 100];
                $jabatan = $k < count($jabatanPengurus) ? $jabatanPengurus[$k] : 'Anggota Biasa';
                $bulan = str_pad((string) (($k % 9) + 1), 2, '0', STR_PAD_LEFT);
                $hari = str_pad((string) (($k % 25) + 1), 2, '0', STR_PAD_LEFT);

                Keanggotaan::create([
                    'id_mahasiswa' => $mhs->id_mahasiswa,
                    'id_ukm' => $ukm->id_ukm,
                    'jabatan' => $jabatan,
                    'status' => 'aktif',
                    'tanggal_daftar' => "2026-$bulan-$hari",
                    'diproses_oleh' => $k === 0 ? null : $ketuaMhs->id_mahasiswa,
                ]);
            }

            Keanggotaan::create([
                'id_mahasiswa' => $mahasiswas[($startOffset + $activeCount) % 100]->id_mahasiswa,
                'id_ukm' => $ukm->id_ukm,
                'jabatan' => 'Anggota Biasa',
                'status' => 'pending',
                'tanggal_daftar' => '2026-11-10',
                'diproses_oleh' => null,
            ]);

            Keanggotaan::create([
                'id_mahasiswa' => $mahasiswas[($startOffset + $activeCount + 1) % 100]->id_mahasiswa,
                'id_ukm' => $ukm->id_ukm,
                'jabatan' => 'Anggota Biasa',
                'status' => 'ditolak',
                'tanggal_daftar' => '2026-11-05',
                'diproses_oleh' => $ketuaMhs->id_mahasiswa,
            ]);
        }

        // 6. Kegiatan
        $kegiatanSamples = [
            ['ukmIdx' => 0, 'nama' => 'Sekolah Riset & Karya Tulis Ilmiah LEPPIM', 'tanggal' => '2026-04-18', 'lokasi' => 'Gedung PKM Lt. 2 UPI', 'deskripsi' => 'Pelatihan metodologi penelitian, penulisan PKM, dan inovasi teknologi untuk anggota baru.'],
            ['ukmIdx' => 0, 'nama' => 'Bumi Siliwangi Scientific Fair 2026', 'tanggal' => '2026-09-22', 'lokasi' => 'Gedung Ahmad Sanusi UPI', 'deskripsi' => 'Pameran karya ilmiah, poster riset, dan seminar inovasi mahasiswa UPI.'],
            ['ukmIdx' => 1, 'nama' => 'Sekolah Advokasi & Kajian Kemasyarakatan', 'tanggal' => '2026-05-12', 'lokasi' => 'Auditorium FPIPS UPI', 'deskripsi' => 'Diskusi publik kebijakan pendidikan dan pelatihan riset sosial.'],
            ['ukmIdx' => 1, 'nama' => 'UKSK Mengabdi: Desa Binaan Lembang', 'tanggal' => '2026-10-03', 'lokasi' => 'Desa Cibogo, Lembang', 'deskripsi' => 'Program literasi masyarakat dan pemberdayaan ekonomi warga desa binaan.'],
            ['ukmIdx' => 2, 'nama' => 'UPI Badminton Internal Championship', 'tanggal' => '2026-06-14', 'lokasi' => 'Sport Hall UPI', 'deskripsi' => 'Kejuaraan seleksi atlet bulu tangkis UPI menuju tingkat nasional.'],
            ['ukmIdx' => 3, 'nama' => 'Liga Futsal Bumi Siliwangi 2026', 'tanggal' => '2026-07-20', 'lokasi' => 'Lapangan Futsal Gymnasium UPI', 'deskripsi' => 'Turnamen futsal antar-fakultas dan UKM di lingkungan UPI.'],
            ['ukmIdx' => 4, 'nama' => 'Sparring Bola Basket Antar-PTN Bandung', 'tanggal' => '2026-08-09', 'lokasi' => 'Gymnasium UPI', 'deskripsi' => 'Pertandingan uji coba persiapan liga bola basket mahasiswa Jawa Barat.'],
            ['ukmIdx' => 5, 'nama' => 'Konser Tahunan PSM UPI Bumi Siliwangi', 'tanggal' => '2026-09-19', 'lokasi' => 'Gedung Kebudayaan UPI', 'deskripsi' => 'Pementasan musik vokal klasik, paduan suara kontemporer, dan lagu daerah nusantara.'],
            ['ukmIdx' => 6, 'nama' => 'Pagelaran Angklung & Tari Sunda KABUMI', 'tanggal' => '2026-10-17', 'lokasi' => 'Amphitheater Taman Isola UPI', 'deskripsi' => 'Pertunjukan seni tradisi angklung, gamelan, dan tari khas Jawa Barat.'],
            ['ukmIdx' => 7, 'nama' => 'Bazar & Rapat Anggota Tahunan KOPMA UPI', 'tanggal' => '2026-05-29', 'lokasi' => 'Plaza Gedung Isola UPI', 'deskripsi' => 'Pameran produk UMKM anggota KOPMA dan sesi mentoring kewirausahaan.'],
            ['ukmIdx' => 8, 'nama' => 'Mentoring Mahasiswa & Bakti Sosial UKDM', 'tanggal' => '2026-04-25', 'lokasi' => 'Masjid Al-Furqan UPI', 'deskripsi' => 'Kajian kepemimpinan pemuda Islam dan santunan masyarakat sekitar Ledeng.'],
            ['ukmIdx' => 9, 'nama' => 'Retreat & Aksi Donor Darah PMK UPI', 'tanggal' => '2026-06-06', 'lokasi' => 'Aula PKM UPI', 'deskripsi' => 'Kebaktian padang anggota PMK dan aksi kemanusiaan donor darah.'],
            ['ukmIdx' => 10, 'nama' => 'Pendidikan Dasar & Konservasi Mahacita', 'tanggal' => '2026-07-11', 'lokasi' => 'Kawasan Gunung Burangrang', 'deskripsi' => 'Pelatihan navigasi darat, P3K alam bebas, dan penanaman bibit pohon.'],
            ['ukmIdx' => 11, 'nama' => 'Pelatihan Jurnalistik & Hunting Foto UPM', 'tanggal' => '2026-08-23', 'lokasi' => 'Sekretariat PKM & Braga Bandung', 'deskripsi' => 'Workshop penulisan feature berita kampus dan teknik fotografi dokumenter.'],
        ];

        $kegiatans = [];
        foreach ($kegiatanSamples as $kg) {
            $kegiatans[] = Kegiatan::create([
                'id_ukm' => $ukms[$kg['ukmIdx']]->id_ukm,
                'nama_kegiatan' => $kg['nama'],
                'tanggal' => $kg['tanggal'],
                'lokasi' => $kg['lokasi'],
                'deskripsi' => $kg['deskripsi'],
            ]);
        }

        // 7. Lomba & detail_lomba_ukm
        $lombaSamples = [
            ['user' => $adminUser->id_user, 'nama' => 'Pekan Ilmiah Mahasiswa Nasional (PIMNAS) XXXIX', 'penyelenggara' => 'Kemendikbudristek / Puspresnas', 'tenggat' => '2026-05-30', 'tautan' => 'https://puspresnas.kemdikbud.go.id/pimnas-2026', 'ukmIndices' => [0, 1]],
            ['user' => $dosenUsers[1]->id_user, 'nama' => 'Kompetisi Debat Mahasiswa Indonesia (KDMI) & Riset Sosial', 'penyelenggara' => 'Balai Pengembangan Talenta Indonesia', 'tenggat' => '2026-07-15', 'tautan' => 'https://puspresnas.kemdikbud.go.id/kdmi', 'ukmIndices' => [1, 0]],
            ['user' => $dosenUsers[0]->id_user, 'nama' => 'POMNAS Cabang Bulu Tangkis & Futsal', 'penyelenggara' => 'BAPOMI Pusat', 'tenggat' => '2026-08-20', 'tautan' => 'https://bapomi.or.id/pomnas-2026', 'ukmIndices' => [2, 3, 4]],
            ['user' => $dosenUsers[5]->id_user, 'nama' => 'PEKSIMINAS Tangkai Vokal & Teater', 'penyelenggara' => 'BPSMI Nasional', 'tenggat' => '2026-09-10', 'tautan' => 'https://peksiminas.kemdikbud.go.id', 'ukmIndices' => [5, 6]],
            ['user' => $dosenUsers[4]->id_user, 'nama' => 'Kompetisi Bisnis Mahasiswa Indonesia (KBMI)', 'penyelenggara' => 'Direktorat Belmawa', 'tenggat' => '2026-06-25', 'tautan' => 'https://simbelmawa.kemdikbud.go.id/kbmi', 'ukmIndices' => [7]],
            ['user' => $adminUser->id_user, 'nama' => 'Lomba Karya Tulis & Fotografi Lingkungan', 'penyelenggara' => 'Kementerian LHK', 'tenggat' => '2026-10-05', 'tautan' => 'https://menlhk.go.id/lomba-mahasiswa', 'ukmIndices' => [10, 11]],
            ['user' => $dosenUsers[3]->id_user, 'nama' => 'Musabaqah & Festival Seni Islami Mahasiswa', 'penyelenggara' => 'Forum LDK Nasional', 'tenggat' => '2026-09-28', 'tautan' => 'https://fsldkn.or.id/mtq-2026', 'ukmIndices' => [8, 5]],
            ['user' => $dosenUsers[4]->id_user, 'nama' => 'Anugerah Pers Mahasiswa & Dokumenter Independen', 'penyelenggara' => 'Aliansi Pers Kampus Indonesia', 'tenggat' => '2026-11-12', 'tautan' => 'https://perskampus.id/award-2026', 'ukmIndices' => [11, 6, 7]],
        ];

        $lombas = [];
        foreach ($lombaSamples as $lb) {
            $lomba = Lomba::create([
                'id_user' => $lb['user'],
                'nama_lomba' => $lb['nama'],
                'penyelenggara' => $lb['penyelenggara'],
                'tenggat_daftar' => $lb['tenggat'],
                'tautan' => $lb['tautan'],
            ]);
            $lombas[] = $lomba;
            $lomba->ukms()->attach(array_map(fn ($idx) => $ukms[$idx]->id_ukm, $lb['ukmIndices']));
        }

        // 8. Partisipasi
        $partisipasiRows = [
            ['mhsIdx' => 0, 'kgIdx' => 0, 'lbIdx' => null, 'peran' => 'Ketua Panitia', 'hasil' => 'Terlaksana dengan 65 peserta', 'poin' => 20, 'status' => 'valid', 'ukmIdx' => 0],
            ['mhsIdx' => 1, 'kgIdx' => 0, 'lbIdx' => null, 'peran' => 'Pemateri Metodologi', 'hasil' => 'Membimbing sesi penulisan KTI', 'poin' => 15, 'status' => 'valid', 'ukmIdx' => 0],
            ['mhsIdx' => 2, 'kgIdx' => 1, 'lbIdx' => null, 'peran' => 'Koordinator Lapangan', 'hasil' => '18 tim riset mempresentasikan karya', 'poin' => 15, 'status' => 'diverifikasi', 'ukmIdx' => 0],
            ['mhsIdx' => 8, 'kgIdx' => 2, 'lbIdx' => null, 'peran' => 'Moderator Kajian', 'hasil' => 'Diikuti 45 peserta aktif', 'poin' => 20, 'status' => 'valid', 'ukmIdx' => 1],
            ['mhsIdx' => 9, 'kgIdx' => 3, 'lbIdx' => null, 'peran' => 'Relawan Pengajar', 'hasil' => 'Program literasi desa binaan sukses', 'poin' => 10, 'status' => 'pending', 'ukmIdx' => 1],
            ['mhsIdx' => 16, 'kgIdx' => 4, 'lbIdx' => null, 'peran' => 'Atlet Ganda Putra', 'hasil' => 'Juara 1 Internal Cup', 'poin' => 15, 'status' => 'valid', 'ukmIdx' => 2],
            ['mhsIdx' => 24, 'kgIdx' => 5, 'lbIdx' => null, 'peran' => 'Kapten Tim', 'hasil' => 'Semifinalis Liga Kampus', 'poin' => 12, 'status' => 'diverifikasi', 'ukmIdx' => 3],
            ['mhsIdx' => 32, 'kgIdx' => 6, 'lbIdx' => null, 'peran' => 'Pemain Inti', 'hasil' => 'Menang 68-60 atas tim tamu', 'poin' => 12, 'status' => 'valid', 'ukmIdx' => 4],
            ['mhsIdx' => 40, 'kgIdx' => 7, 'lbIdx' => null, 'peran' => 'Solois & Dirigen', 'hasil' => 'Penampil Terbaik Konser', 'poin' => 18, 'status' => 'valid', 'ukmIdx' => 5],
            ['mhsIdx' => 48, 'kgIdx' => 8, 'lbIdx' => null, 'peran' => 'Pemeran Utama', 'hasil' => 'Pementasan sukses 300 penonton', 'poin' => 15, 'status' => 'diverifikasi', 'ukmIdx' => 6],
            ['mhsIdx' => 56, 'kgIdx' => 9, 'lbIdx' => null, 'peran' => 'Tenant Wirausaha', 'hasil' => 'Omzet terbaik kategori kuliner', 'poin' => 15, 'status' => 'valid', 'ukmIdx' => 7],
            ['mhsIdx' => 64, 'kgIdx' => 10, 'lbIdx' => null, 'peran' => 'Panitia Perlengkapan', 'hasil' => 'Distribusi 120 paket sembako', 'poin' => 10, 'status' => 'pending', 'ukmIdx' => 8],
            ['mhsIdx' => 72, 'kgIdx' => 11, 'lbIdx' => null, 'peran' => 'Relawan Medis', 'hasil' => 'Terkumpul 85 kantong darah', 'poin' => 12, 'status' => 'valid', 'ukmIdx' => 9],
            ['mhsIdx' => 80, 'kgIdx' => 12, 'lbIdx' => null, 'peran' => 'Tim Navigasi', 'hasil' => 'Penanaman 250 bibit pohon', 'poin' => 18, 'status' => 'valid', 'ukmIdx' => 10],
            ['mhsIdx' => 88, 'kgIdx' => 13, 'lbIdx' => null, 'peran' => 'Fotografer Lapangan', 'hasil' => '15 foto masuk pameran kampus', 'poin' => 12, 'status' => 'diverifikasi', 'ukmIdx' => 11],
            ['mhsIdx' => 0, 'kgIdx' => null, 'lbIdx' => 0, 'peran' => 'Ketua Tim PKM-RSH', 'hasil' => 'Medali Perak PIMNAS 2026', 'poin' => 35, 'status' => 'valid', 'ukmIdx' => 0],
            ['mhsIdx' => 3, 'kgIdx' => null, 'lbIdx' => 0, 'peran' => 'Anggota Tim Riset', 'hasil' => 'Medali Perak PIMNAS 2026', 'poin' => 30, 'status' => 'valid', 'ukmIdx' => 0],
            ['mhsIdx' => 10, 'kgIdx' => null, 'lbIdx' => 1, 'peran' => 'Pembicara Utama Tim Debat', 'hasil' => 'Finalis Nasional KDMI', 'poin' => 30, 'status' => 'diverifikasi', 'ukmIdx' => 1],
            ['mhsIdx' => 17, 'kgIdx' => null, 'lbIdx' => 2, 'peran' => 'Atlet Tunggal Putri', 'hasil' => 'Medali Perunggu POMNAS', 'poin' => 35, 'status' => 'valid', 'ukmIdx' => 2],
            ['mhsIdx' => 41, 'kgIdx' => null, 'lbIdx' => 3, 'peran' => 'Vokalis Sopran', 'hasil' => 'Juara Harapan 1 PEKSIMINAS', 'poin' => 25, 'status' => 'valid', 'ukmIdx' => 5],
            ['mhsIdx' => 57, 'kgIdx' => null, 'lbIdx' => 4, 'peran' => 'Founder Tim Startup', 'hasil' => 'Lolos Pendanaan KBMI 2026', 'poin' => 40, 'status' => 'valid', 'ukmIdx' => 7],
            ['mhsIdx' => 81, 'kgIdx' => null, 'lbIdx' => 5, 'peran' => 'Penulis Esai Konservasi', 'hasil' => 'Menunggu Pengumuman Finalis', 'poin' => 0, 'status' => 'pending', 'ukmIdx' => 10],
            ['mhsIdx' => 89, 'kgIdx' => null, 'lbIdx' => 7, 'peran' => 'Sutradara Dokumenter', 'hasil' => 'Nominasi Film Pendek Terbaik', 'poin' => 25, 'status' => 'diverifikasi', 'ukmIdx' => 11],
        ];

        foreach ($partisipasiRows as $p) {
            $targetUkm = $ukms[$p['ukmIdx']];
            Partisipasi::create([
                'id_mahasiswa' => $mahasiswas[$p['mhsIdx']]->id_mahasiswa,
                'id_kegiatan' => $p['kgIdx'] !== null ? $kegiatans[$p['kgIdx']]->id_kegiatan : null,
                'id_lomba' => $p['lbIdx'] !== null ? $lombas[$p['lbIdx']]->id_lomba : null,
                'peran' => $p['peran'],
                'hasil_capaian' => $p['hasil'],
                'poin_skpi' => $p['poin'],
                'status' => $p['status'],
                'diverifikasi_oleh' => $p['status'] === 'pending' ? null : $ketuaByUkm[$targetUkm->id_ukm],
                'divalidasi_oleh' => $p['status'] === 'valid' ? $targetUkm->id_dosen : null,
            ]);
        }
    }
}
