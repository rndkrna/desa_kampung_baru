<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Daftar Permissions
        $permissions = [
            // Konten
            'kelola-profil-desa',
            'kelola-pejabat',
            'kelola-berita',
            'kelola-agenda',
            'kelola-galeri',
            'kelola-statistik',
            'kelola-apbdes',
            'kelola-fasilitas',
            // Layanan & Interaksi
            'kelola-layanan',
            'proses-pengajuan-layanan',
            'kelola-aspirasi',
            'moderasi-lapak',
            // Sistem
            'kelola-pengguna',
            'lihat-log-aktivitas',
            'kelola-pengaturan',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // 2. Daftar Roles & Assignment
        // Super Admin: Semua hak akses
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $superAdmin->syncPermissions(Permission::all());

        // Admin Desa: Kelola konten publik & transparansi
        $adminDesa = Role::firstOrCreate(['name' => 'admin_desa', 'guard_name' => 'web']);
        $adminDesa->syncPermissions([
            'kelola-profil-desa',
            'kelola-pejabat',
            'kelola-berita',
            'kelola-agenda',
            'kelola-galeri',
            'kelola-statistik',
            'kelola-apbdes',
            'kelola-fasilitas',
            'moderasi-lapak',
            'kelola-layanan',
        ]);

        // Operator Layanan: Fokus proses pengajuan & aspirasi warga
        $operator = Role::firstOrCreate(['name' => 'operator_layanan', 'guard_name' => 'web']);
        $operator->syncPermissions([
            'proses-pengajuan-layanan',
            'kelola-aspirasi',
            'moderasi-lapak',
        ]);

        // Warga: Akun warga biasa
        Role::firstOrCreate(['name' => 'warga', 'guard_name' => 'web']);
    }
}
