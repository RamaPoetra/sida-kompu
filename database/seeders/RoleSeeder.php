<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ROLE
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'pegawai']);

        // USER ADMIN / KATIM
        $admin = User::firstOrCreate(
            ['email' => 'katim@gmail.com'],
            [
                'name'     => 'Ketua Tim',
                'nip'      => '11111111',
                'password' => Hash::make('123456'),
            ]
        );
        $admin->assignRole('admin');

        // USER PEGAWAI
        $pegawai = User::firstOrCreate(
            ['email' => 'pegawai@gmail.com'],
            [
                'name'     => 'Pegawai',
                'nip'      => '22222222',
                'password' => Hash::make('123456'),
            ]
        );
        $pegawai->assignRole('pegawai');
    }
}
