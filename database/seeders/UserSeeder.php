<?php

namespace Database\Seeders;

use App\Models\Penduduk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'id'        => 1,
            'name'      => 'Admin SiDesa',
            'email'     => 'admin@gmail.com',
            'password'  => '123123123',
            'status'    => 'approved',
            'role_id'   => '1', // => 'Admin'
        ]);

        User::create([
            'id'        => 2,
            'name'      => 'Penduduk 1',
            'email'     => 'penduduk1@gmail.com',
            'password'  => '123123123',
            'status'    => 'approved',
            'role_id'   => '2', // => 'User'
        ]);

        Penduduk::create([
            'user_id'           => 2,
            'nik'               => '1234567891234567',
            'nama'              => 'Penduduk 1',
            'jenis_kelamin'     => 'Perempuan',
            'tanggal_lahir'     => '2005-01-01',
            'tempat_lahir'      => 'Cirebon',
            'alamat'            => 'Cirebon',
            'status_perkawinan' => 'belum_kawin',
            'status' => 'aktif',
        ]);
    }
}
