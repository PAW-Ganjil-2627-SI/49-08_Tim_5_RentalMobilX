<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class KetentuanPaket extends Model { protected $table='ketentuan_paket'; protected $primaryKey='id_ketentuan'; public $timestamps=false; protected $fillable=['id_paket','isi_ketentuan','urutan']; public function paket(){return $this->belongsTo(PaketSewa::class,'id_paket','id_paket');} }
