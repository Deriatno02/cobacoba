<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KaryawanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create karyawan user
        $user = User::create([
            'name' => 'Karyawan Test',
            'email' => 'karyawan@example.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
        ]);

        // Create karyawan record
        Karyawan::create([
            'user_id' => $user->id,
            'barcode' => '123456789',
            'bonus' => 0,
        ]);
    }
}
