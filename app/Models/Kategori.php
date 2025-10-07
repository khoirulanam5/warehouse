<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'kategori';
    // Primary key
    protected $primaryKey = 'id_kategori';
    // Tipe primary key
    protected $keyType = 'string';
    // Non auto increment
    public $incrementing = false;
    // Kolom tabel
    protected $fillable = ['id_kategori', 'nama_kategori'];
    // Kolom yang disembunyikan
    protected $hidden = ['created_at','updated_at'];
}
