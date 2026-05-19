<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persembahan;
use App\Models\Jemaat;

class PersembahanController extends Controller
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
        $data = Persembahan::with('jemaat')->get();
        return view('persembahan.index', compact('data'));
    }

    // FORM TAMBAH
    public function create()
    {
        $jemaat = \App\Models\Jemaat::all();
        return view('persembahan.create', compact('jemaat'));
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
    $request->validate([
        'tipe_persembahan' => 'required',
        'kegiatan' => 'required',
        'tanggal' => 'required',
        'jumlah' => 'required'
    ]);

    Persembahan::create([
        'tipe_persembahan' => $request->tipe_persembahan,
        'kegiatan' => $request->kegiatan,
        'tanggal' => $request->tanggal,
        'jumlah' => $request->jumlah,
        'id_jemaat' => $request->id_jemaat,
        'keterangan' => $request->keterangan,
    ]);

    return redirect()->route('persembahan.index');
    }

    // FORM EDIT
    public function edit($id)
    {
        $persembahan = Persembahan::findOrFail($id);
        $jemaat = Jemaat::all();
        return view('persembahan.edit', compact('persembahan','jemaat'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
    $request->validate([
        'tipe_persembahan' => 'required',
        'kegiatan' => 'required',
        'tanggal' => 'required',
        'jumlah' => 'required'
    ]);

    $persembahan = Persembahan::findOrFail($id);

    $id_jemaat = $request->tipe_persembahan == 'individu'
        ? $request->id_jemaat
        : null;

    $persembahan->update([
        'id_jemaat' => $id_jemaat,
        'tipe_persembahan' => $request->tipe_persembahan,
        'kegiatan' => $request->kegiatan,
        'tanggal' => $request->tanggal,
        'jumlah' => $request->jumlah,
        'keterangan' => $request->keterangan,
    ]);

    return redirect('/persembahan')->with('success','Data berhasil diupdate');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        $persembahan = Persembahan::findOrFail($id);
        $persembahan->delete();

        return redirect('/persembahan')->with('success','Data berhasil dihapus');
    }
}