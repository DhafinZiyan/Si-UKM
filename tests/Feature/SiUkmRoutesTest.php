<?php

namespace Tests\Feature;

use App\Models\Partisipasi;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiUkmRoutesTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guest_routes_dan_detail_ukm_berjalan(): void
    {
        $this->get('/')->assertOk()->assertSee('LEPPIM UPI');
        $this->get('/ukm/1')->assertOk()->assertSee('LEPPIM UPI')->assertSee('FPMIPA');
        $this->getJson('/ukm/1')
            ->assertOk()
            ->assertJsonPath('data.nama_ukm', 'LEPPIM UPI')
            ->assertJsonPath('data.jumlah_anggota_aktif', 20);
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk()->assertSee('Fakultas (UPI)');
    }

    public function test_login_bcrypt_dan_crud_admin(): void
    {
        $this->post('/login', [
            'identifier' => 'admin',
            'password' => '123456',
        ])->assertRedirect('/admin');

        $this->get('/admin/users')->assertOk()->assertSee('Drs. Hendra Wijaya');
        $this->get('/admin/ukm')->assertOk()->assertSee('KABUMI UPI');
        $this->get('/admin/lomba')->assertOk()->assertSee('PIMNAS');

        $this->post('/admin/ukm', [
            'id_dosen' => 1,
            'nama_ukm' => 'UKM Uji Coba Test',
            'kategori' => 'Olahraga',
            'deskripsi' => 'Deskripsi uji coba',
        ])->assertRedirect();

        $this->assertDatabaseHas('ukm', ['nama_ukm' => 'UKM Uji Coba Test']);
    }

    public function test_akses_mahasiswa_biasa_dan_pengurus_ukm(): void
    {
        $biasa = User::where('username', 'raka.nugroho')->firstOrFail();
        $this->actingAs($biasa);
        $this->get('/mahasiswa')->assertOk()->assertSee('Total Poin SKPI Valid');
        $this->get('/mahasiswa/ukm')->assertOk()->assertSee('LEPPIM UPI');
        $this->get('/mahasiswa/partisipasi')->assertOk();
        $this->get('/mahasiswa/pengurus/keanggotaan')->assertRedirect('/mahasiswa');

        $this->post('/mahasiswa/partisipasi', [
            'sumber' => 'lomba',
            'id_lomba' => 1,
            'peran' => 'Peserta Uji Coba',
            'hasil_capaian' => 'Finalis',
        ])->assertRedirect();

        $this->assertDatabaseHas('partisipasi', [
            'id_mahasiswa' => $biasa->mahasiswa->id_mahasiswa,
            'peran' => 'Peserta Uji Coba',
            'status' => 'pending',
        ]);

        $ketua = User::where('username', 'aditya.pratama')->firstOrFail();
        $this->actingAs($ketua);
        $this->get('/mahasiswa/pengurus/keanggotaan')->assertOk()->assertSee('LEPPIM UPI');
        $this->get('/mahasiswa/pengurus/kegiatan')->assertOk();
        $this->get('/mahasiswa/pengurus/verifikasi')->assertOk();
    }

    public function test_akses_dan_validasi_dosen_pembimbing(): void
    {
        $dosen = User::where('username', 'siti.aminah')->firstOrFail();
        $this->actingAs($dosen);
        $this->get('/dosen/ukm')->assertOk()->assertSee('LEPPIM UPI');
        $this->get('/dosen/validasi')->assertOk();

        $verifItem = Partisipasi::where('status', 'diverifikasi')->firstOrFail();
        $this->put('/dosen/validasi/' . $verifItem->id_partisipasi, [
            'poin_skpi' => 25,
        ])->assertRedirect();

        $this->assertDatabaseHas('partisipasi', [
            'id_partisipasi' => $verifItem->id_partisipasi,
            'status' => 'valid',
            'poin_skpi' => 25,
        ]);
    }

    public function test_edit_profil_tiap_role_dan_upload_sertifikat(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $this->actingAs($admin)->get('/admin/profil')->assertOk()->assertSee('Edit Profil Admin');

        $dosen = User::where('username', 'siti.aminah')->firstOrFail();
        $this->actingAs($dosen)->get('/dosen/profil')->assertOk()->assertSee('Edit Profil Dosen');

        Storage::fake('public');
        $mhs = User::where('username', 'raka.nugroho')->firstOrFail();
        $this->actingAs($mhs)->get('/mahasiswa/profil')->assertOk()->assertSee('Edit Profil Mahasiswa');

        $file = UploadedFile::fake()->create('sertifikat-lomba.pdf', 120, 'application/pdf');
        $this->post('/mahasiswa/partisipasi', [
            'sumber' => 'lomba',
            'id_lomba' => 1,
            'peran' => 'Peserta Sertifikat',
            'sertifikat' => $file,
        ])->assertRedirect();

        $created = Partisipasi::where('id_mahasiswa', $mhs->mahasiswa->id_mahasiswa)
            ->where('peran', 'Peserta Sertifikat')
            ->firstOrFail();

        $this->assertNotNull($created->file_sertifikat);
        Storage::disk('public')->assertExists($created->file_sertifikat);
        $this->get('/partisipasi/' . $created->id_partisipasi . '/sertifikat')->assertOk();
    }

    public function test_register_wajib_email_upi_dan_nim_7_angka(): void
    {
        $this->post('/register', [
            'username' => 'uji.luar',
            'email' => 'luar@gmail.com',
            'nim' => '2601099',
            'nama' => 'Mahasiswa Uji',
            'prodi' => 'Ilmu Komputer',
            'no_telp' => '081234567890',
            'password' => '123456',
        ])->assertSessionHasErrors('email');

        $this->post('/register', [
            'username' => 'uji.upi',
            'email' => 'uji.upi@upi.edu',
            'nim' => '2601099',
            'nama' => 'Mahasiswa UPI',
            'prodi' => 'Ilmu Komputer',
            'no_telp' => '081234567890',
            'password' => '123456',
        ])->assertRedirect('/mahasiswa');

        $this->assertDatabaseHas('mahasiswa', ['nim' => '2601099']);
    }
}
