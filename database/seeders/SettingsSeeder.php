<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General Settings
            [
                'key' => 'app_name',
                'value' => 'Tracking Armada',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Nama Aplikasi',
                'description' => 'Nama aplikasi yang ditampilkan di header dan title'
            ],
            [
                'key' => 'app_description',
                'value' => 'Sistem tracking perjalanan armada berbasis GPS',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Deskripsi Aplikasi',
                'description' => 'Deskripsi singkat aplikasi'
            ],
            [
                'key' => 'company_name',
                'value' => 'PT. Armada Transportasi',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Nama Perusahaan',
                'description' => 'Nama perusahaan pemilik aplikasi'
            ],
            [
                'key' => 'company_address',
                'value' => 'Jl. Contoh No. 123, Jakarta',
                'type' => 'textarea',
                'group' => 'general',
                'label' => 'Alamat Perusahaan',
                'description' => 'Alamat lengkap perusahaan'
            ],
            [
                'key' => 'company_phone',
                'value' => '+62 21 1234 5678',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Telepon Perusahaan',
                'description' => 'Nomor telepon perusahaan'
            ],
            [
                'key' => 'company_email',
                'value' => 'info@armada-transport.com',
                'type' => 'string',
                'group' => 'general',
                'label' => 'Email Perusahaan',
                'description' => 'Email kontak perusahaan'
            ],

            // Appearance Settings
            [
                'key' => 'primary_color',
                'value' => '#0d6efd',
                'type' => 'string',
                'group' => 'appearance',
                'label' => 'Warna Utama',
                'description' => 'Warna utama aplikasi (hex code)'
            ],
            [
                'key' => 'show_logo',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'appearance',
                'label' => 'Tampilkan Logo',
                'description' => 'Menampilkan logo perusahaan di header'
            ],
            [
                'key' => 'footer_text',
                'value' => '© 2024 Tracking Armada. All rights reserved.',
                'type' => 'string',
                'group' => 'appearance',
                'label' => 'Teks Footer',
                'description' => 'Teks yang ditampilkan di footer'
            ],

            // System Settings
            [
                'key' => 'timezone',
                'value' => 'Asia/Jakarta',
                'type' => 'string',
                'group' => 'system',
                'label' => 'Timezone',
                'description' => 'Timezone default aplikasi'
            ],
            [
                'key' => 'date_format',
                'value' => 'd/m/Y',
                'type' => 'string',
                'group' => 'system',
                'label' => 'Format Tanggal',
                'description' => 'Format tampilan tanggal'
            ],
            [
                'key' => 'time_format',
                'value' => 'H:i',
                'type' => 'string',
                'group' => 'system',
                'label' => 'Format Waktu',
                'description' => 'Format tampilan waktu'
            ],
            [
                'key' => 'maintenance_mode',
                'value' => '0',
                'type' => 'boolean',
                'group' => 'system',
                'label' => 'Mode Maintenance',
                'description' => 'Aktifkan mode maintenance'
            ],

            // Email Settings
            [
                'key' => 'mail_from_name',
                'value' => 'Tracking Armada',
                'type' => 'string',
                'group' => 'email',
                'label' => 'Nama Pengirim Email',
                'description' => 'Nama yang ditampilkan sebagai pengirim email'
            ],
            [
                'key' => 'mail_from_address',
                'value' => 'noreply@armada-transport.com',
                'type' => 'string',
                'group' => 'email',
                'label' => 'Email Pengirim',
                'description' => 'Alamat email pengirim'
            ],

            // Tracking Settings
            [
                'key' => 'gps_update_interval',
                'value' => '30',
                'type' => 'integer',
                'group' => 'tracking',
                'label' => 'Interval Update GPS (detik)',
                'description' => 'Interval waktu update posisi GPS dalam detik'
            ],
            [
                'key' => 'auto_refresh_map',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'tracking',
                'label' => 'Auto Refresh Peta',
                'description' => 'Otomatis refresh peta tracking'
            ],
            [
                'key' => 'map_center_lat',
                'value' => '-6.2088',
                'type' => 'string',
                'group' => 'tracking',
                'label' => 'Latitude Pusat Peta',
                'description' => 'Latitude default pusat peta'
            ],
            [
                'key' => 'map_center_lng',
                'value' => '106.8456',
                'type' => 'string',
                'group' => 'tracking',
                'label' => 'Longitude Pusat Peta',
                'description' => 'Longitude default pusat peta'
            ],
            [
                'key' => 'map_zoom_level',
                'value' => '10',
                'type' => 'integer',
                'group' => 'tracking',
                'label' => 'Level Zoom Peta',
                'description' => 'Level zoom default peta'
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
