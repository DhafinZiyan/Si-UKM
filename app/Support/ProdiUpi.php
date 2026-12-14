<?php

namespace App\Support;

class ProdiUpi
{
    public const FAKULTAS_PRODI = [
        'FPMIPA' => [
            'Ilmu Komputer',
            'Pendidikan Ilmu Komputer',
            'Pendidikan Matematika',
            'Matematika',
            'Fisika',
            'Pendidikan Fisika',
            'Kimia',
            'Pendidikan Kimia',
            'Biologi',
            'Pendidikan Biologi',
            'Pendidikan Ilmu Pengetahuan Alam (Pendidikan IPA)',
        ],
        'FPTI' => [
            'Teknik Sipil',
            'Teknik Elektro',
            'Arsitektur',
            'Teknik Mesin',
            'Teknik Kimia',
            'Teknik Logistik',
            'Teknologi Pangan',
        ],
        'FPEB' => [
            'Manajemen',
            'Akuntansi',
            'Ilmu Ekonomi dan Keuangan Islam',
            'Pendidikan Akuntansi',
            'Pendidikan Bisnis',
            'Pendidikan Ekonomi',
        ],
        'FPIPS' => [
            'Ilmu Komunikasi',
            'Ilmu Hukum',
            'Pendidikan Geografi',
            'Pendidikan Sejarah',
            'Pendidikan Sosiologi',
        ],
        'FIP' => [
            'Psikologi',
            'Pendidikan Guru Sekolah Dasar (PGSD)',
            'Administrasi Pendidikan',
            'Bimbingan dan Konseling',
            'Teknologi Pendidikan',
        ],
        'FPBS' => [
            'Pendidikan Bahasa Inggris',
            'Pendidikan Bahasa Sunda',
            'Bahasa dan Sastra Indonesia',
            'Bahasa dan Sastra Inggris',
            'Pendidikan Bahasa Jepang',
        ],
        'FPOK' => [
            'Pendidikan Kepelatihan Olahraga',
            'Pendidikan Jasmani, Kesehatan, dan Rekreasi (PJKR)',
            'Ilmu Keolahragaan',
            'Keperawatan',
            'Gizi',
        ],
        'FPSD' => [
            'Desain Komunikasi Visual',
            'Pendidikan Seni Tari',
            'Pendidikan Seni Musik',
            'Pendidikan Seni Rupa',
            'Film dan Televisi',
        ],
    ];

    public static function allProdis(): array
    {
        return array_merge(...array_values(self::FAKULTAS_PRODI));
    }

    public static function getFakultas(?string $prodi): string
    {
        if (! $prodi) {
            return '-';
        }
        foreach (self::FAKULTAS_PRODI as $fakultas => $prodis) {
            if (in_array($prodi, $prodis, true)) {
                return $fakultas;
            }
        }
        return '-';
    }
}
