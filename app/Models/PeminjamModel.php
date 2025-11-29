<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamModel extends Model
{
    // Nama tabel di database
    protected $table = 'peminjam'; // Nama tabel yang baru
    // Nama kolom primary key
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false; 

    // Field/Kolom database yang diizinkan untuk diisi (insert/update)
    // SINKRONKAN DENGAN NAMA KOLOM SQL YANG BARU
    protected $allowedFields = ['nim', 'nama', 'status', 'kelas', 'prodi', 'nomor_hp']; 
}