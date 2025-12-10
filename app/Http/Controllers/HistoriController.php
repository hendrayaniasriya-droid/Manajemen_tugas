<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tugas;

class HistoriController extends Controller
{
    public function index()
    {
        $user = Auth::User();
        if ($user->jabatan == 'Karyawan') {
            $data = [
                'title'               => 'Histori Tugas',
                'menuKaryawanTugas'   => 'active',
                'histori'             => Tugas::with('user','tugas','admin')
                                      ->where('user_id', $user->id)
                                      ->get()
            ];
            return view('karyawan/histori/index', $data);
        }
    }

    public function updateSudah(Request $request, $id)
    {
        $tugas = Tugas::findOrFail($id);

        $request->validate([
            'is_sudah' => 'boolean'
        ]);

        $tugas->is_sudah = $request->is_sudah;
        $tugas->update();

        return back()->with('success', 'Data Berhasil Diperbarui');
    }
}