<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sidi;
use App\Models\Jemaat;
use App\Models\Pendeta;

class SidiController extends Controller
{
    public function __construct()
    {
        if(!session()->has('user')){
            header('Location: /login');
            exit();
        }
    }

    // TAMPIL DATA
    public function index()
   {
        $data = Sidi::with('jemaat', 'pendeta')->get();
        return view('sidi.index', compact('data'));
   }

    // FORM TAMBAH
    public function create()
    {
        $jemaat = Jemaat::all();
        $pendeta = Pendeta::all();
        return view('sidi.create', compact('jemaat', 'pendeta'));
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'id_jemaat' => 'required',
            'id_pendeta' => 'required',
            'tanggal_sidi' => 'required',
        ]);

        Sidi::create([
            'id_jemaat' => $request->id_jemaat,
            'id_pendeta' => $request->id_pendeta,
            'tanggal_sidi' => $request->tanggal_sidi,
        ]);

        return redirect('/sidi')->with('success','Data berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit($id)
    {
        $sidi = Sidi::findOrFail($id);
        $jemaat = Jemaat::all();
        $pendeta = Pendeta::all();

        return view('sidi.edit', compact('sidi','jemaat', 'pendeta'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_jemaat' => 'required',
             'id_pendeta' => 'required',
            'tanggal_sidi' => 'required',
        ]);

        $sidi = Sidi::findOrFail($id);

        $sidi->update([
            'id_jemaat' => $request->id_jemaat,
            'id_pendeta' => $request->id_pendeta,
            'tanggal_sidi' => $request->tanggal_sidi,
        ]);

        return redirect('/sidi')->with('success','Data berhasil diupdate');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        $sidi = Sidi::findOrFail($id);
        $sidi->delete();

        return redirect('/sidi')->with('success','Data berhasil dihapus');
    }
}