<?php

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    // Nama tabel di database
    protected $table = 'buku'; 
    // Nama kolom primary key
    protected $primaryKey = 'id';
    // Return data sebagai array
    protected $returnType = 'array';
    // Waktu otomatis (opsional)
    protected $useTimestamps = false; 

    // Field/Kolom database yang diizinkan untuk diisi (insert/update)
    protected $allowedFields = ['nomor_buku','judul', 'penulis', 'penerbit', 'tahun', 'stok']; 
}