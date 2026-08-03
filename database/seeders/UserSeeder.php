<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // =============================================
        // Create Administrator Account
        // =============================================
        $admin = User::firstOrCreate(
            ['email' => 'admin@santanamekar.desa.id'],
            [
                'name' => 'Admin Sarah',
                'username' => 'admin_sarah',
                'email' => 'admin@santanamekar.desa.id',
                'password' => Hash::make('password'),
                'role' => UserRole::ADMINISTRATOR,
                'phone' => '081234567890',
            ]
        );
        $admin->assignRole('administrator');

        // =============================================
        // Create Tourism Officer Accounts
        // =============================================
        $officer1 = User::firstOrCreate(
            ['email' => 'officer@santanamekar.desa.id'],
            [
                'name' => 'Officer Ahmad',
                'username' => 'officer_ahmad',
                'email' => 'officer@santanamekar.desa.id',
                'password' => Hash::make('password'),
                'role' => UserRole::TOURISM_OFFICER,
                'phone' => '081234567891',
            ]
        );
        $officer1->assignRole('tourism_officer');

        $officer2 = User::firstOrCreate(
            ['email' => 'petugas@santanamekar.desa.id'],
            [
                'name' => 'Petugas Rini',
                'username' => 'petugas_rini',
                'email' => 'petugas@santanamekar.desa.id',
                'password' => Hash::make('password'),
                'role' => UserRole::TOURISM_OFFICER,
                'phone' => '081234567892',
            ]
        );
        $officer2->assignRole('tourism_officer');
    }
}
