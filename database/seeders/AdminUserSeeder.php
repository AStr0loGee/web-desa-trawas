<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@desatrawas.test'],
            [
                'name' => 'Admin Desa',
                'password' => Hash::make('StrongPassword123!'), //nanti diganti sesuai keinginan
                'is_admin' => true,
            ]
        );
    }
}
