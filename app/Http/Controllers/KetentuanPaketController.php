<?php
namespace App\Http\Controllers;
use App\Models\KetentuanPaket; use App\Models\PaketSewa; use Illuminate\Http\Request;
class KetentuanPaketController extends Controller {
 public function index(){ $ketentuan=KetentuanPaket::with('paket')->orderBy('id_paket')->orderBy('urutan')->paginate(15); return view('ketentuan.index',compact('ketentuan')); }
 public function create(){ $item=new KetentuanPaket(); $pakets=PaketSewa::orderBy('nama_paket')->get(); return view('ketentuan.form',compact('item','pakets')); }
 public function store(Request $request){ KetentuanPaket::create($request->validate(['id_paket'=>'required|exists:paket_sewa,id_paket','isi_ketentuan'=>'required|string|max:255','urutan'=>'required|integer|min:1'])); return redirect()->route('ketentuan.index')->with('success','Ketentuan berhasil ditambahkan.'); }
 public function edit(KetentuanPaket $ketentuan){ $item=$ketentuan; $pakets=PaketSewa::orderBy('nama_paket')->get(); return view('ketentuan.form',compact('item','pakets')); }
 public function update(Request $request,KetentuanPaket $ketentuan){ $ketentuan->update($request->validate(['id_paket'=>'required|exists:paket_sewa,id_paket','isi_ketentuan'=>'required|string|max:255','urutan'=>'required|integer|min:1'])); return redirect()->route('ketentuan.index')->with('success','Ketentuan berhasil diperbarui.'); }
 public function destroy(KetentuanPaket $ketentuan){ $ketentuan->delete(); return redirect()->route('ketentuan.index')->with('success','Ketentuan berhasil dihapus.'); }
}
