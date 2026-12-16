<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PaketSewa extends Model {
 protected $table='paket_sewa'; protected $primaryKey='id_paket'; public $timestamps=false;
 protected $fillable=['nama_paket','deskripsi','termasuk_sopir','termasuk_bbm','batas_km_per_hari','biaya_tambahan_per_hari','aktif'];
 protected $casts=['termasuk_sopir'=>'boolean','termasuk_bbm'=>'boolean','aktif'=>'boolean','batas_km_per_hari'=>'integer','biaya_tambahan_per_hari'=>'decimal:2'];
 public function durasi(){return $this->hasMany(DurasiSewa::class,'id_paket','id_paket');}
 public function ketentuan(){return $this->hasMany(KetentuanPaket::class,'id_paket','id_paket')->orderBy('urutan');}
}
