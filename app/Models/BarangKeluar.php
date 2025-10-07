<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    use HasFactory;

    protected $table = 'barang_keluar';
    protected $primaryKey = 'id_keluar';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id_keluar', 'id_user', 'id_produk', 'tanggal_keluar', 'jumlah_keluar'];

    protected $hidden = ['created_at', 'updated_at'];

    // Relasi dengan tabel User dan Produk One to One
    public function user() 
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function produk() 
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
