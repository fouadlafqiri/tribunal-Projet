<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            CertificateTypeSeeder::class,
            EmployeeSeeder::class,
            SettingSeeder::class,
            GeneratedCertificatesSeeder::class,
        ]);
    }
}
