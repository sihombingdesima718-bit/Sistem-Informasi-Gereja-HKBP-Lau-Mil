<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kematian;
use App\Models\Jemaat;

class KematianController extends Controller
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
        $data = Kematian::with('jemaat')->get();
        return view('kematian.index', compact('data'));
    }

    // FORM TAMBAH
    public function create()
    {
        $jemaat = Jemaat::all();
        return view('kematian.create', compact('jemaat'));
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'id_jemaat' => 'required',
            'tanggal_meninggal' => 'required',
            'keterangan' => 'required',
        ]);

        Kematian::create([
            'id_jemaat' => $request->id_jemaat,
            'tanggal_meninggal' => $request->tanggal_meninggal,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('/kematian')->with('success','Data berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit($id)
    {
        $kematian = Kematian::findOrFail($id);
        $jemaat = Jemaat::all();
        return view('kematian.edit', compact('kematian','jemaat'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_jemaat' => 'required',
            'tanggal_meninggal' => 'required',
            'keterangan' => 'required',
        ]);

        $kematian = Kematian::findOrFail($id);
        $kematian->update([
            'id_jemaat' => $request->id_jemaat,
            'tanggal_meninggal' => $request->tanggal_meninggal,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('/kematian')->with('success','Data berhasil diupdate');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        $kematian = Kematian::findOrFail($id);
        $kematian->delete();

        return redirect('/kematian')->with('success','Data berhasil dihapus');
    }
}