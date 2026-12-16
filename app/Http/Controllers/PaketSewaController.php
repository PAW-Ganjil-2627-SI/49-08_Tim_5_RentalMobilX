<?php
namespace App\Http\Controllers;
use App\Models\PaketSewa; use Illuminate\Http\Request; use Illuminate\Validation\Rule;
class PaketSewaController extends Controller {
 public function index(){ $pakets=PaketSewa::withCount(['durasi','ketentuan'])->orderBy('id_paket')->paginate(10); return view('paket.index',compact('pakets')); }
 public function create(){ $paket=new PaketSewa(); return view('paket.form',compact('paket')); }
 public function store(Request $request){ $data=$this->validated($request); PaketSewa::create($data); return redirect()->route('paket.index')->with('success','Paket sewa berhasil ditambahkan.'); }
 public function edit(PaketSewa $paket){ return view('paket.form',compact('paket')); }
 public function update(Request $request,PaketSewa $paket){ $data=$this->validated($request,$paket); $paket->update($data); return redirect()->route('paket.index')->with('success','Paket sewa berhasil diperbarui.'); }
 public function destroy(PaketSewa $paket){ $paket->delete(); return redirect()->route('paket.index')->with('success','Paket sewa berhasil dihapus.'); }
 private function validated(Request $request, ?PaketSewa $paket=null): array { return $request->validate(['nama_paket'=>['required','string','max:50',Rule::unique('paket_sewa','nama_paket')->ignore($paket?->id_paket,'id_paket')],'deskripsi'=>['nullable','string'],'termasuk_sopir'=>['nullable','boolean'],'termasuk_bbm'=>['nullable','boolean'],'batas_km_per_hari'=>['nullable','integer','min:1'],'biaya_tambahan_per_hari'=>['required','numeric','min:0'],'aktif'=>['nullable','boolean']]) + ['termasuk_sopir'=>$request->boolean('termasuk_sopir'),'termasuk_bbm'=>$request->boolean('termasuk_bbm'),'aktif'=>$request->boolean('aktif')]; }
}
