<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaketSewaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('paket_sewa')->insert([
            ['id_paket'=>1,'nama_paket'=>'Lepas Kunci','deskripsi'=>'Sewa mobil saja, Anda mengemudi sendiri.','termasuk_sopir'=>0,'termasuk_bbm'=>0,'batas_km_per_hari'=>null,'biaya_tambahan_per_hari'=>0,'aktif'=>1],
            ['id_paket'=>2,'nama_paket'=>'All-in','deskripsi'=>'Mobil, sopir, BBM, tol dan parkir sudah termasuk.','termasuk_sopir'=>1,'termasuk_bbm'=>1,'batas_km_per_hari'=>150,'biaya_tambahan_per_hari'=>350000,'aktif'=>1],
            ['id_paket'=>3,'nama_paket'=>'Luar Kota','deskripsi'=>'Perjalanan antarkota dengan sopir berpengalaman.','termasuk_sopir'=>1,'termasuk_bbm'=>0,'batas_km_per_hari'=>300,'biaya_tambahan_per_hari'=>250000,'aktif'=>1],
        ]);

        $durasi = [];
        foreach ([[1,'1 Hari',1,0],[1,'3 Hari',3,5],[1,'7 Hari',7,10],[1,'30 Hari',30,20],[2,'1 Hari',1,0],[2,'3 Hari',3,5],[2,'7 Hari',7,8],[3,'2 Hari',2,0],[3,'4 Hari',4,5],[3,'7 Hari',7,10]] as $d) {
            $durasi[] = ['id_paket'=>$d[0],'label'=>$d[1],'jumlah_hari'=>$d[2],'diskon_persen'=>$d[3]];
        }
        DB::table('durasi_sewa')->insert($durasi);

        $rows = [
            [1,'Penyewa wajib memiliki SIM A aktif dan KTP asli.'],
            [1,'Jaminan berupa KTP/KK dan deposit sesuai jenis mobil.'],
            [1,'BBM, tol, dan parkir ditanggung penyewa.'],
            [1,'Mobil dikembalikan dengan kondisi BBM sama seperti saat diambil.'],
            [2,'Sopir bertugas maksimal 12 jam per hari.'],
            [2,'Batas jarak 150 km/hari, kelebihan dikenakan Rp 3.000/km.'],
            [2,'BBM, tol, dan parkir sudah termasuk dalam harga.'],
            [2,'Biaya makan dan penginapan sopir tidak termasuk jika menginap.'],
            [3,'Tujuan di luar wilayah Jabodetabek, wajib diinformasikan saat pemesanan.'],
            [3,'Batas jarak 300 km/hari, kelebihan dikenakan Rp 3.000/km.'],
            [3,'BBM, tol, dan parkir ditanggung penyewa.'],
            [3,'Uang makan dan penginapan sopir Rp 150.000/malam ditanggung penyewa.'],
        ];
        $ket = [];
        foreach ($rows as $i => $r) {
            $ket[] = ['id_paket'=>$r[0],'isi_ketentuan'=>$r[1],'urutan'=>($i%4)+1];
        }
        DB::table('ketentuan_paket')->insert($ket);
    }
}
