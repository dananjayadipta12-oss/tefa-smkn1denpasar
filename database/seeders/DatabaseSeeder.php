<?php

namespace database\seeders;

use App\Models\User;
use App\Models\Department;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Default
        User::create([
            'name' => 'Admin TeFa Skensa',
            'email' => 'admin@skensa.com',
            'password' => Hash::make('password123'),
        ]);

        // 2. Data Master Jurusan
        $rpl = Department::create([
            'name' => 'RPL',
            'description' => 'Rekayasa Perangkat Lunak - Solusi Software & Aplikasi',
        ]);

        $tkj = Department::create([
            'name' => 'TKJ',
            'description' => 'Teknik Komputer & Jaringan - Solusi Infrastruktur & Hardware',
        ]);

        $dkv = Department::create([
            'name' => 'DKV',
            'description' => 'Desain Komunikasi Visual - Solusi Kreatif & Branding',
        ]);

        // 3. Data Master Produk & Jasa
        Product::create([
            'department_id' => $rpl->id,
            'name' => 'Jasa Pembuatan Website',
            'type' => 'jasa',
            'description' => 'Layanan pembuatan website profil sekolah, landing page, UMKM, maupun sistem informasi custom berkualitas tinggi dikerjakan oleh siswa bertalenta.',
            'price' => 300000,
            'stock' => 0,
            'whatsapp_number' => '6281234567890',
            'whatsapp_message' => 'Hai, saya mau sewa jasa pembuatan website. Apakah bisa?',
            'is_active' => true
        ]);

        Product::create([
            'department_id' => $tkj->id,
            'name' => 'SSD Kingston 512GB',
            'type' => 'barang',
            'description' => 'Komponen penyimpanan SSD berkecepatan tinggi termasuk jasa instalasi sistem operasi Windows/Linux legal gratis di laboratorium TKJ.',
            'price' => 800000,
            'stock' => 10,
            'whatsapp_number' => '6281234567891',
            'whatsapp_message' => 'Hai, saya mau mencari SSD Kingston 512GB. Apakah masih tersedia?',
            'is_active' => true
        ]);

        Product::create([
            'department_id' => $dkv->id,
            'name' => 'Desain Poster',
            'type' => 'jasa',
            'description' => 'Jasa pembuatan desain poster publikasi, infografis, baliho, ataupun kebutuhan media sosial yang estetis dan komunikatif.',
            'price' => 150000,
            'stock' => 0,
            'whatsapp_number' => '6281234567892',
            'whatsapp_message' => 'Hai, saya mau memesan jasa desain poster. Apakah bisa?',
            'is_active' => true
        ]);

        // 4. Konfigurasi Awal Sistem
        Setting::create([
            'customer_service_name' => 'Hubungi CS TeFa Skensa',
            'customer_service_whatsapp' => '6281234567890',
            'school_name' => 'SMK Negeri 1 Denpasar',
            'hero_title' => 'Teaching Factory (TeFa) Skensa',
            'hero_subtitle' => 'Platform Etalase Produk dan Jasa Kreatif Unggulan Karya Siswa Hebat SMK Negeri 1 Denpasar.',
        ]);
    }
}