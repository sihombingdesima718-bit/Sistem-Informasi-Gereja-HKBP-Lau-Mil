<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pendeta;

class PendetaController extends Controller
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
        $data = Pendeta::all();
        return view('pendeta.index', compact('data'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('pendeta.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'nama_pendeta' => 'required',
            'no_hp' => 'required'
        ]);

        Pendeta::create([
            'nama_pendeta' => $request->nama_pendeta,
            'no_hp' => $request->no_hp,
        ]);

        return redirect('/pendeta')->with('success','Data berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit($id)
    {
        $pendeta = Pendeta::findOrFail($id);
        return view('pendeta.edit', compact('pendeta'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pendeta' => 'required',
            'no_hp' => 'required'
        ]);

        $pendeta = Pendeta::findOrFail($id);

        $pendeta->update([
            'nama_pendeta' => $request->nama_pendeta,
            'no_hp' => $request->no_hp
        ]);

        return redirect('/pendeta')->with('success','Data berhasil diupdate');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        $pendeta = Pendeta::findOrFail($id);
        $pendeta->delete();

        return redirect('/pendeta')->with('success','Data berhasil dihapus');
    }
}