<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pernikahan;
use App\Models\Jemaat;
use App\Models\Pendeta;

class PernikahanController extends Controller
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
        $data = Pernikahan::with('suami','istri','pendeta')->get();
        return view('pernikahan.index', compact('data'));
    }

    // FORM TAMBAHk
    public function create()
    {
        $jemaat = Jemaat::all();
        $pendeta = Pendeta::all();
        return view('pernikahan.create', compact('jemaat','pendeta'));
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'id_suami' => 'required',
            'id_istri' => 'required',
            'id_pendeta' => 'required',
            'tanggal_nikah' => 'required',
        ]);

        Pernikahan::create([
            'id_suami' => $request->id_suami,
            'id_istri' => $request->id_istri,
            'id_pendeta' => $request->id_pendeta,
            'tanggal_nikah' => $request->tanggal_nikah,
        ]);

        return redirect('/pernikahan')->with('success','Data berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit($id)
    {
        $pernikahan = Pernikahan::findOrFail($id);
        $jemaat = Jemaat::all();
        $pendeta = Pendeta::all();

        return view('pernikahan.edit', compact('pernikahan','jemaat','pendeta'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_suami' => 'required',
            'id_istri' => 'required',
            'id_pendeta' => 'required',
            'tanggal_nikah' => 'required',
        ]);

        $pernikahan = Pernikahan::findOrFail($id);

        $pernikahan->update([
            'id_suami' => $request->id_suami,
            'id_istri' => $request->id_istri,
            'id_pendeta' => $request->id_pendeta,
            'tanggal_nikah' => $request->tanggal_nikah,
        ]);

        return redirect('/pernikahan')->with('success','Data berhasil diupdate');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        $pernikahan = Pernikahan::findOrFail($id);
        $pernikahan->delete();

        return redirect('/pernikahan')->with('success','Data berhasil dihapus');
    }
}