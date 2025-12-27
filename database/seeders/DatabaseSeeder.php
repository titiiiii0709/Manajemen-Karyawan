<?php

use App\Models\Karyawan;

Karyawan::insert([
    [
        'nama_karyawan' => 'Andi Saputra',
        'posisi' => 'Programmer',
        'gaji' => 7000000,
        'tanggal_masuk' => '2023-01-10',
        'status_kerja' => 'aktif'
    ],
    [
        'nama_karyawan' => 'Budi Santoso',
        'posisi' => 'Designer',
        'gaji' => 6000000,
        'tanggal_masuk' => '2022-05-12',
        'status_kerja' => 'aktif'
    ],
    [
        'nama_karyawan' => 'Citra Dewi',
        'posisi' => 'HRD',
        'gaji' => 6500000,
        'tanggal_masuk' => '2021-03-01',
        'status_kerja' => 'tidak'
    ],
    [
        'nama_karyawan' => 'Deni Pratama',
        'posisi' => 'Admin',
        'gaji' => 5000000,
        'tanggal_masuk' => '2020-07-20',
        'status_kerja' => 'aktif'
    ],
    [
        'nama_karyawan' => 'Eka Putri',
        'posisi' => 'Marketing',
        'gaji' => 5500000,
        'tanggal_masuk' => '2022-11-15',
        'status_kerja' => 'aktif'
    ]
]);
