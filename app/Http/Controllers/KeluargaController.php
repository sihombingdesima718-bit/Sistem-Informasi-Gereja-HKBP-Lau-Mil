<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keluarga;
use App\Models\Sektor;

class KeluargaController extends Controller
{
    public function __construct()
    {
        if(!session()->has('user')){
            redirect('/login')->send();
        }
    }

    public function index(Request $request)
    {
        $search = $request->search;

        $data = Keluarga::with('sektor')
            ->when($search, function ($query) use ($search) {
                $query->where('nama_kepala_keluarga','like','%'.$search.'%');
            })
            ->get();

        return view('keluarga.index', compact('data'));
    }

    public function create()
    {
        $sektor = Sektor::all();
        return view('keluarga.create', compact('sektor'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kepala_keluarga' => 'required',
            'alamat' => 'required',
            'id_sektor' => 'required'
        ]);

        Keluarga::create([
          'nama_kepala_keluarga' => $request->nama_kepala_keluarga,
          'alamat' => $request->alamat,
          'id_sektor' => $request->id_sektor
        ]);

        return redirect('/keluarga')->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = Keluarga::findOrFail($id);
        $sektor = Sektor::all();

        return view('keluarga.edit', compact('data','sektor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kepala_keluarga' => 'required',
             'alamat' => 'required',
            'id_sektor' => 'required'
        ]);

        $data = Keluarga::findOrFail($id);
        $data->update([
             'nama_kepala_keluarga' => $request->nama_kepala_keluarga,
             'alamat' => $request->alamat,
             'id_sektor' => $request->id_sektor
        ]);

        return redirect('/keluarga')->with('success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Keluarga::findOrFail($id)->delete();
        return redirect('/keluarga')->with('success','Data berhasil dihapus');
    }
}