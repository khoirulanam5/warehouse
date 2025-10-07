<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    use HasFactory;

    protected $table = 'barang_masuk';
    protected $primaryKey = 'id_masuk';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['id_masuk', 'id_user', 'id_produk', 'tanggal_masuk', 'jumlah_masuk'];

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
