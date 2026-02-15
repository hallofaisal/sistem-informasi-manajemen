<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'library_name',
                'value' => 'Perpustakaan Digital',
                'type' => 'string',
                'description' => 'Nama perpustakaan',
            ],
            [
                'key' => 'borrow_duration',
                'value' => '7',
                'type' => 'integer',
                'description' => 'Durasi peminjaman dalam hari',
            ],
            [
                'key' => 'fine_per_day',
                'value' => '1000',
                'type' => 'integer',
                'description' => 'Denda per hari keterlambatan (Rp)',
            ],
            [
                'key' => 'max_borrow',
                'value' => '3',
                'type' => 'integer',
                'description' => 'Maksimal peminjaman per anggota',
            ],
            [
                'key' => 'library_address',
                'value' => 'Jl. Perpustakaan No. 123',
                'type' => 'string',
                'description' => 'Alamat perpustakaan',
            ],
            [
                'key' => 'library_phone',
                'value' => '021-12345678',
                'type' => 'string',
                'description' => 'Nomor telepon perpustakaan',
            ],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
