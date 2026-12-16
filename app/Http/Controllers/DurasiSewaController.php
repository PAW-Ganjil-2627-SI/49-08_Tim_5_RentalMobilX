<?php
namespace App\Http\Controllers;
use App\Models\DurasiSewa; use App\Models\PaketSewa; use Illuminate\Http\Request;
class DurasiSewaController extends Controller {
 public function index(){ $durasi=DurasiSewa::with('paket')->orderBy('id_paket')->orderBy('jumlah_hari')->paginate(15); return view('durasi.index',compact('durasi')); }
 public function create(){ $item=new DurasiSewa(); $pakets=PaketSewa::orderBy('nama_paket')->get(); return view('durasi.form',compact('item','pakets')); }
 public function store(Request $request){ DurasiSewa::create($request->validate(['id_paket'=>'required|exists:paket_sewa,id_paket','label'=>'required|string|max:50','jumlah_hari'=>'required|integer|min:1','diskon_persen'=>'required|numeric|min:0|max:100'])); return redirect()->route('durasi.index')->with('success','Durasi berhasil ditambahkan.'); }
 public function edit(DurasiSewa $durasi){ $item=$durasi; $pakets=PaketSewa::orderBy('nama_paket')->get(); return view('durasi.form',compact('item','pakets')); }
 public function update(Request $request,DurasiSewa $durasi){ $durasi->update($request->validate(['id_paket'=>'required|exists:paket_sewa,id_paket','label'=>'required|string|max:50','jumlah_hari'=>'required|integer|min:1','diskon_persen'=>'required|numeric|min:0|max:100'])); return redirect()->route('durasi.index')->with('success','Durasi berhasil diperbarui.'); }
 public function destroy(DurasiSewa $durasi){ $durasi->delete(); return redirect()->route('durasi.index')->with('success','Durasi berhasil dihapus.'); }
}
