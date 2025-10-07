<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;
    
    // Nama tabel
    protected $table = 'produk';
    // Primary key
    protected $primaryKey = 'id_produk';
    // Tipe primary key
    protected $keyType = 'string';
    // Non auto increment
    public $incrementing = false;
    // Kolom tabel
    protected $fillable = ['id_produk', 'id_kategori', 'kode_produk', 'nama_produk', 'stok'];
    // Kolom yang disembunyikan
    protected $hidden = ['created_at', 'updated_at'];

    // Relasi dengan tabel Kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    // Relasi dengan tabel BarangMasuk dan BarangKeluar One to Many
    public function barangMasuk()
    {
        return $this->hasMany(BarangMasuk::class, 'id_produk', 'id_produk');
    }

    public function barangKeluar()
    {
        return $this->hasMany(BarangKeluar::class, 'id_produk', 'id_produk');
    }
}
