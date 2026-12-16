<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DurasiSewa extends Model { protected $table='durasi_sewa'; protected $primaryKey='id_durasi'; public $timestamps=false; protected $fillable=['id_paket','label','jumlah_hari','diskon_persen']; protected $casts=['jumlah_hari'=>'integer','diskon_persen'=>'decimal:2']; public function paket(){return $this->belongsTo(PaketSewa::class,'id_paket','id_paket');} }
