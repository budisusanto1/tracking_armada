<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Armada;
use App\Models\Driver;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'nama' => 'Administrator',
            'email' => 'admin@tracking.com',
            'phone' => '081234567890',
            'password' => Hash::make('password'),
            'level' => 1, // Admin
            'is_email_verified' => true,
            'is_phone_verified' => true,
        ]);

        // Create driver users
        $driver1 = User::create([
            'nama' => 'John Driver',
            'email' => 'driver1@tracking.com',
            'phone' => '081234567891',
            'password' => Hash::make('password'),
            'level' => 3, // Driver
            'is_email_verified' => true,
            'is_phone_verified' => true,
        ]);

        $driver2 = User::create([
            'nama' => 'Jane Driver',
            'email' => 'driver2@tracking.com',
            'phone' => '081234567892',
            'password' => Hash::make('password'),
            'level' => 3, // Driver
            'is_email_verified' => true,
            'is_phone_verified' => true,
        ]);

        // Create armadas
        $armada1 = Armada::create([
            'no_polisi' => 'B 1234 ABC',
            'tipe' => 'Truck Box',
            'kapasitas' => 5000,
            'status' => 'aktif',
        ]);

        $armada2 = Armada::create([
            'no_polisi' => 'B 5678 DEF',
            'tipe' => 'Pickup',
            'kapasitas' => 1000,
            'status' => 'aktif',
        ]);

        $armada3 = Armada::create([
            'no_polisi' => 'B 9012 GHI',
            'tipe' => 'Truck Container',
            'kapasitas' => 10000,
            'status' => 'aktif',
        ]);

                // Create drivers
        Driver::create([
            'id_user' => $driver1->id,
            'id_armada' => $armada1->id_armada,
            'kontak' => '081234567890',
        ]);
        
        Driver::create([
            'id_user' => $driver2->id,
            'id_armada' => $armada2->id_armada,
            'kontak' => '081234567891',
        ]);

        // Seed settings
        $this->call(SettingsSeeder::class);

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin login: admin@tracking.com / password');
        $this->command->info('Driver 1 login: driver1@tracking.com / password');
        $this->command->info('Driver 2 login: driver2@tracking.com / password');
    }
}
