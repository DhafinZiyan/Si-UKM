<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $rows = DB::table('mahasiswa')->orderBy('id_mahasiswa')->get(['id_mahasiswa', 'nim']);
        $used = [];

        foreach ($rows as $row) {
            $raw = preg_replace('/\D+/', '', (string) $row->nim);
            if (strlen($raw) === 9 && str_starts_with($raw, '20')) {
                $candidate = substr($raw, 2);
            } elseif (strlen($raw) >= 7) {
                $candidate = substr($raw, -7);
            } else {
                $candidate = str_pad($raw, 7, '0', STR_PAD_LEFT);
            }

            while (isset($used[$candidate])) {
                $num = ((int) $candidate + 1) % 10000000;
                $candidate = str_pad((string) $num, 7, '0', STR_PAD_LEFT);
            }

            $used[$candidate] = true;

            if ($candidate !== $row->nim) {
                DB::table('mahasiswa')
                    ->where('id_mahasiswa', $row->id_mahasiswa)
                    ->update(['nim' => $candidate]);
            }
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE mahasiswa MODIFY nim VARCHAR(7) NOT NULL');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE mahasiswa MODIFY nim VARCHAR(20) NOT NULL');
        }
    }
};
