<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jemaat;
use App\Models\Keluarga;

class JemaatController extends Controller
{
    // TAMPIL DATA + SEARCH
    public function index(Request $request)
    {
        $search = $request->search;

        $data = Jemaat::with('keluarga.sektor')
            ->when($search, function ($query) use ($search) {
                $query->where('nama', 'like', '%' . $search . '%');
            })
            ->get();

        return view('jemaat.index', compact('data'));
    }

    // FORM TAMBAH
    public function create()
    {
        $keluarga = Keluarga::all();
        return view('jemaat.create', compact('keluarga'));
    }

    // SIMPAN DATA
    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'no_hp' => 'required|numeric',
        'id_keluarga' => 'required'
    ]);

    Jemaat::create($request->all());

    return redirect('/jemaat')->with('success','Data berhasil ditambahkan');
}

    
    public function edit($id)
    {
        $data = Jemaat::find($id);
        $keluarga = Keluarga::all();

        return view('jemaat.edit', compact('data', 'keluarga'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $data = Jemaat::find($id);

        $data->nama = $request->nama;
        $data->jenis_kelamin = $request->jenis_kelamin;
        $data->tempat_lahir = $request->tempat_lahir;
        $data->tanggal_lahir = $request->tanggal_lahir;
        $data->alamat = $request->alamat;
        $data->no_hp = $request->no_hp;
        $data->id_keluarga = $request->id_keluarga;

        $data->save();

        return redirect('/jemaat')->with('success', 'Data berhasil diupdate');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        Jemaat::find($id)->delete();
        return redirect('/jemaat')->with('success', 'Data berhasil dihapus');
    }
}