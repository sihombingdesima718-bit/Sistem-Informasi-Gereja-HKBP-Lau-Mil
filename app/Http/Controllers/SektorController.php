<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sektor;

class SektorController extends Controller
{
    public function index()
    {
        $data = Sektor::all();
        return view('sektor.index', compact('data'));
    }

    public function create()
    {
        return view('sektor.create');
    }

    public function store(Request $request)
    {
        $data = new Sektor();
        $data->nama_sektor = $request->nama_sektor;
        $data->save();

        return redirect('/sektor')->with('success','Data berhasil disimpan');
    }

    public function edit($id)
    {
        $data = Sektor::find($id);
        return view('sektor.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Sektor::find($id);
        $data->nama_sektor = $request->nama_sektor;
        $data->save();

        return redirect('/sektor')->with('success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Sektor::find($id)->delete();
        return redirect('/sektor')->with('success','Data berhasil dihapus');
    }
}