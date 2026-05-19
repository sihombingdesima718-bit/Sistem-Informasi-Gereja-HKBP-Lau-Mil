<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Baptisan;
use App\Models\Jemaat;
use App\Models\Pendeta;

class BaptisanController extends Controller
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
        $data = Baptisan::with('jemaat', 'pendeta')->get();
        return view('baptisan.index', compact('data'));
    }

    // FORM TAMBAH
    public function create()
    {
        $jemaat = Jemaat::all();
        $pendeta = Pendeta::all();
        return view('baptisan.create', compact('jemaat', 'pendeta'));
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'id_jemaat' => 'required',
            'id_pendeta' => 'required',
            'tanggal_baptis' => 'required|date',
        ]);

        Baptisan::create([
            'id_jemaat' => $request->id_jemaat,
            'id_pendeta' => $request->id_pendeta,
            'tanggal_baptis' => $request->tanggal_baptis,
        ]);

        return redirect('/baptisan')->with('success', 'Data berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit($id)
    {
        $baptisan = Baptisan::findOrFail($id);
        $jemaat = Jemaat::all();
        $pendeta = Pendeta::all();

        return view('baptisan.edit', compact('baptisan', 'jemaat', 'pendeta'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_jemaat' => 'required',
            'id_pendeta' => 'required',
            'tanggal_baptis' => 'required|date',
        ]);

        $baptisan = Baptisan::findOrFail($id);

        $baptisan->update([
            'id_jemaat' => $request->id_jemaat,
            'id_pendeta' => $request->id_pendeta,
            'tanggal_baptis' => $request->tanggal_baptis,
        ]);

        return redirect('/baptisan')->with('success', 'Data berhasil diupdate');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        $baptisan = Baptisan::findOrFail($id);
        $baptisan->delete();

        return redirect('/baptisan')->with('success', 'Data berhasil dihapus');
    }
}