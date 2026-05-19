<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

   public function login(Request $request)
{
    $user = User::where('email',$request->email)->first();

    if($user){
        if(Hash::check($request->password, $user->password)){
            session(['user'=>$user]);
            return redirect('/dashboard');
        }
    }

    return redirect('/login')->with('error','Login gagal');
}

    public function dashboard()
{
    if(!session()->has('user')){
        return redirect('/login');
    }

    $jumlahJemaat = \App\Models\Jemaat::count();
    $jumlahKeluarga = \App\Models\Keluarga::count();
    $jumlahSektor = \App\Models\Sektor::count();
    $jumlahBaptisan = \App\Models\Baptisan::count();
    $jumlahSidi = \App\Models\Sidi::count();
    $jumlahPernikahan = \App\Models\Pernikahan::count();
    $jumlahKematian = \App\Models\Kematian::count();
    $jumlahPendeta = \App\Models\Pendeta::count();
    $jumlahPersembahan = \App\Models\Persembahan::count();

    return view('dashboard', compact(
        'jumlahJemaat',
        'jumlahKeluarga',
        'jumlahSektor',
        'jumlahBaptisan',
        'jumlahSidi', 
        'jumlahPernikahan',
        'jumlahKematian',
        'jumlahPendeta',
        'jumlahPersembahan'
    ));
}

    public function logout()
    {
        session()->forget('user');
        return redirect('/login');
    }
}