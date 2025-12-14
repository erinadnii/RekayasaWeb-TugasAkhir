<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model {
    protected $table = 'produk';
    public $timestamps = false;
    protected $fillable = [
        'kategori_id',
        'nama_produk',
        'ukuran',
        'harga',
        'stok',
        'deskripsi'
    ];

    public function kategori(){
        return $this->belongsTo(Kategori::class,'kategori_id');
    }
}
