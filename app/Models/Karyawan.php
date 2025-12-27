<?php

class Karyawan extends Model
{
    protected $fillable = [
        'nama_karyawan',
        'posisi',
        'gaji',
        'tanggal_masuk',
        'status_kerja'
    ];
}
