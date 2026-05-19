<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function create()
    {
    $sektor = \App\Models\Sektor::all();
    return view('keluarga.create', compact('sektor'));
    }
}
