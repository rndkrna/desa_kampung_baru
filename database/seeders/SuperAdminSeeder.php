<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@desakampungbaru.id'],
            [
                'name' => 'Administrator Desa Kampung Baru',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $admin->assignRole('super_admin');

        // Operator sample
        $operator = User::firstOrCreate(
            ['email' => 'operator@desakampungbaru.id'],
            [
                'name' => 'Operator Pelayanan',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $operator->assignRole('operator_layanan');
    }
}
