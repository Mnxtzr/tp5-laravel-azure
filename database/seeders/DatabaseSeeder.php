<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $akun = [
            ['name' => 'Admin Gudang',  'email' => 'admin@gudang.test',  'role' => 'admin', 'password' => 'password-admin'],
            ['name' => 'Staff Gudang',  'email' => 'staff@gudang.test',  'role' => 'staff', 'password' => 'password-staff'],
            ['name' => 'Viewer Gudang', 'email' => 'viewer@gudang.test', 'role' => 'viewer', 'password' => 'password-viewer'],
        ];

        foreach ($akun as $a) {
            User::updateOrCreate(
                ['email' => $a['email']],
                ['name' => $a['name'], 'role' => $a['role'], 'password' => Hash::make($a['password'])]
            );
        }
    }
}
