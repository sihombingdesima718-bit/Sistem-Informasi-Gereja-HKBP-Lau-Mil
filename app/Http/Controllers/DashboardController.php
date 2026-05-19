<?php

namespace App\Http\Controllers;

use App\Models\Jemaat;
use App\Models\Keluarga;
use App\Models\Sektor;
use App\Models\Baptisan;
use App\Models\Sidi;
use App\Models\Kematian;
use App\Models\Persembahan;
use App\Models\Pernikahan;
use App\Models\Pendeta;

class DashboardController extends Controller
{
    public function index()
{
    $jumlahJemaat = Jemaat::count();
    $jumlahKeluarga = Keluarga::count();
    $jumlahSektor = Sektor::count();
    $jumlahBaptisan = Baptisan::count();
    $jumlahSidi = Sidi::count();
    $jumlahKematian = Kematian::count();
    $jumlahPersembahan = Persembahan::count();
    $jumlahPernikahan = Pernikahan::count();
    $jumlahPendeta = Pendeta::count();


    return view('dashboard', compact(
        'jumlahJemaat',
        'jumlahKeluarga',
        'jumlahSektor',
        'jumlahBaptisan',
        'jumlahSidi',
        'jumlahKematian',
        'jumlahPersembahan',
        'jumlahPernikahan',
        'jumlahPendeta',
    ));
}
}