<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // panggil semua seeder yang kamu punya
        $this->call([
            AdminUserSeeder::class,
            StrukturOrganisasiSeeder::class,
        ]);
    }
}
