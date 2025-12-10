<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
use App\Models\User;

class AuthController extends Controller
{
    public function login(){
        return view ('auth/login');
    }

        public function register(){
        return view ('auth/register');
    }
     public function registeradmin(){
        return view ('auth/admin');
    }

    
    public function loginProses(Request $request){
        $request->validate([
            'email'         => 'required',
            'password'      => 'required|min:8',
        ],[
            'email.required'       => 'Email Tidak Boleh Kosong',
            'password.required'    => 'Password Tidak Boleh Kosong',
            'password.min'         => 'Password Minimal 8 Karakter',
        ]);
        
        
        $data = array(
            'email'         => $request->email,
            'password'      => $request->password,
        );

        if (Auth::attempt($data)) {
            return redirect()->route('dashboard')->with('success','Anda Berhasil Login');
        } else {
            return redirect()->back()->with('error','Email atau Password Salah');
        }

    }

    public function registerProses(Request $request){
        $request->validate([
            'nama'          => 'required',
            'email'         => 'required',
            'password'      => 'required|min:8|confirmed',
        ],[  
            'nama.required'       => 'Nama Tidak Boleh Kosong',
            'email.required'       => 'Email Tidak Boleh Kosong',
            'password.required'    => 'Password Tidak Boleh Kosong',
            'password.min'         => 'Password Minimal 8 Karakter',
            'password.confirmed'   => 'Password harus sama',
        ]);

        User::create([
            'jabatan' => $request->jabatan ?? 'Karyawan',
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Pendaftaran Berhasil!');
    }

    public function logout(){
        Auth::logout();

        return redirect()->route('login')->with('success','Anda Berhasil Logout');
    }

}
