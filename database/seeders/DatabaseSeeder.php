<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Arrival;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun ADMIN (Petugas Pelabuhan)
        User::create([
            'name' => 'Petugas Admin',
            'email' => 'admin@pelabuhan.com',
            'password' => Hash::make('password'), // Password: password
            'role' => 'admin',
        ]);

        // 2. Buat Akun AGENT (Pemilik Kapal)
        $agent = User::create([
            'name' => 'Budi Agen Kapal',
            'email' => 'agent@kapal.com',
            'password' => Hash::make('password'), // Password: password
            'role' => 'agent',
        ]);

        // 3. Buat Data Dummy Kedatangan (Opsional, biar dashboard gak kosong)
        Arrival::create([
            'user_id' => $agent->id,
            'ship_name' => 'MV. SEJAHTERA 01',
            'call_sign' => 'ABCD1',
            'flag' => 'Indonesia',
            'grt' => 3500,
            'origin_port' => 'Surabaya',
            'destination_port' => 'Makassar',
            'eta' => now()->addDays(2), // Datang 2 hari lagi
            'status' => 'pending', // Belum diverifikasi
        ]);
    }
}