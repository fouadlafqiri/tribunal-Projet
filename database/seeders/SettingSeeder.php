<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'court_name',
                'value' => 'المحكمة الابتدائية',
            ],
            [
                'key' => 'chief_name',
                'value' => 'رئيس كتابة الضبط',
            ],
            [
                'key' => 'logo_path',
                'value' => null,
            ],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
