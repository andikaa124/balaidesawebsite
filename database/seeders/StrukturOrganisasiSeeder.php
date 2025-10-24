<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StrukturOrganisasi;

class StrukturOrganisasiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nama' => 'Budi Santoso',
                'jabatan' => 'Kepala Desa',
                'keterangan' => 'Memimpin penyelenggaraan pemerintahan desa.',
            ],
            [
                'nama' => 'Siti Aminah',
                'jabatan' => 'Sekretaris Desa',
                'keterangan' => 'Membantu administrasi dan tata usaha desa.',
            ],
            [
                'nama' => 'Agus Prasetyo',
                'jabatan' => 'Bendahara Desa',
                'keterangan' => 'Mengelola keuangan desa.',
            ],
            [
                'nama' => 'Rina Wulandari',
                'jabatan' => 'Kasi Pelayanan',
                'keterangan' => 'Membantu masyarakat dalam layanan umum.',
            ],
            [
                'nama' => 'Joko Purnomo',
                'jabatan' => 'Kasi Pembangunan',
                'keterangan' => 'Mengkoordinasi pembangunan di desa.',
            ],
        ];

        foreach ($data as $item) {
            StrukturOrganisasi::firstOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }
    }
}
