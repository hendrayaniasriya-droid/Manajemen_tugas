<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DaftarTugas;
use App\Models\Tugas;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DaftarTugasController extends Controller
{
       public function index(){
               $data = [
            'title'            => 'Tambah Daftar Tugas',
            'menuAdminDaftarTugas'   => 'active',
            'user'             => User::where('jabatan', 'Karyawan')->where('is_tugas',false)->get(),
            'tugas'             => Tugas::all(),
        ];
        return view('admin/daftartugas/index',$data);
    }

    public function store(Request $request){
        $request->validate([
            'tugas'            => 'required',
        ],[  
            'tugas.required'              => 'Tugas Tidak Boleh Kosong',
        ]);

        $daftartugas = new DaftarTugas;
        $daftartugas->tugas          = $request->tugas;
        $daftartugas->save();

        return redirect()->route('daftartugas')->with('success', 'Data Tugas Berhasil Ditambahkan');
    }
}
