<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Tenant;
use App\Models\Technician;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Kategori (PENTING: Agar form keluhan tidak error)
        $categories = ['Listrik', 'Air / Pipa', 'AC / Pendingin', 'Sipil / Bangunan', 'Internet / Network'];
        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }

        // 2. Buat Akun Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 3. Buat Akun Tenant (Lengkap dengan data Unit)
        $tenantUser = User::create([
            'name' => 'Budi Tenant',
            'email' => 'tenan@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'tenant',
        ]);
        
        // PENTING: Buat data relasi ke tabel tenants
        Tenant::create([
            'user_id' => $tenantUser->id,
            'unit_number' => 'A-101', // Contoh Unit
            'phone' => '081234567890',
        ]);

        // 4. Buat Akun Teknisi (Lengkap dengan data Spesialisasi)
        $techUser = User::create([
            'name' => 'Joko Teknisi',
            'email' => 'teknisi@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'technician',
        ]);

        // PENTING: Buat data relasi ke tabel technicians
        // Ini yang memperbaiki error "is_available on null"
        Technician::create([
            'user_id' => $techUser->id,
            'specialization' => 'Listrik & AC',
            'is_available' => true,
        ]);
        
        // (Opsional) Buat 1 Teknisi lagi biar rame
        $techUser2 = User::create([
            'name' => 'Siti Reparasi',
            'email' => 'teknisi2@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'technician',
        ]);

        Technician::create([
            'user_id' => $techUser2->id,
            'specialization' => 'Pipa & Sipil',
            'is_available' => true,
        ]);
    }
}