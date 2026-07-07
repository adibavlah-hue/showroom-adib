<?php

namespace App\Models;

use CodeIgniter\Model;

class KendaraanModel extends Model 
{
    // Nama tabel di database
    protected $table = 'kendaraan';

    // Primary key dari tabel
    protected $primaryKey = 'id';

    // Field yang diizinkan untuk diisi (input)
    protected $allowedFields = ['nama', 'harga', 'deskripsi', 'foto'];

    // Opsional: Jika ingin menggunakan fitur timestamps (created_at, updated_at)
    // protected $useTimestamps = true;
}