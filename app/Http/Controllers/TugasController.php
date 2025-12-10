<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tugas;
use App\Models\DaftarTugas;
use App\Exports\TugasExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class TugasController extends Controller
{
    public function index(){
        $user = Auth::user();

        if ($user->jabatan == 'Admin') {
            $data = [
                'title'            => 'Data Tugas',
                'menuAdminTugas'   => 'active',
                'tugas'            => Tugas::with('user', 'tugas')->get(),
            ];
            return view('admin/tugas/index',$data);

        } else {
            $data = [
                'title'               => 'Data Tugas',
                'menuKaryawanTugas'   => 'active',
                'tugas' => Tugas::with('user','tugas','admin')
                ->where('user_id', $user->id)
                ->whereIn('status', ['menunggu', 'diterima'])
              ->get(),
            ];
            return view('karyawan/tugas/index', $data);
        }
    }

    public function create(){
        $data = [
            'title'            => 'Tambah Data Tugas',
            'menuAdminTugas'   => 'active',
            'user'             => User::where('jabatan', 'Karyawan')->get(),
            'daftartugas'      => DaftarTugas::all()
        ];
        return view('admin/tugas/create',$data);
    }

    public function store(Request $request){
        $request->validate([
            'user_id'          => 'required',
            'keterangan'          => 'required',
            'tugas_id'            => 'required',
            'tanggal_mulai'    => 'required',
            'tanggal_selesai'  => 'required',
        ],[
            'user_id.required'            => 'Nama Tidak Boleh Kosong',
            'keterangan.required'              => 'Keterangan Tidak Boleh Kosong',
            'tugas_id.required'              => 'Tugas Tidak Boleh Kosong',
            'tanggal_mulai.required'      => 'Tanggal Mulai Tidak Boleh Kosong',
            'tanggal_selesai.required'    => 'Tanggal Selesai Tidak Boleh Kosong',
        ]);

        $user = User::findOrFail($request->user_id);

        $tugas = new Tugas;
        $tugas->user_id         = $request->user_id;
        $tugas->admin_id         = Auth::id();
        $tugas->tugas_id        = $request->tugas_id;
        $tugas->tanggal_mulai   = $request->tanggal_mulai;
        $tugas->tanggal_selesai = $request->tanggal_selesai;
        $tugas->keterangan      = $request->keterangan;
        $tugas->save();

        $tugas->is_tugas        = 1;
        $user->is_tugas = true;
        $user->save();

        return redirect()->route('tugas')->with('success', 'Data Berhasil Ditambahkan');
    }

    public function edit($id){
        $data = [
            'title'            => 'Edit Data Tugas',
            'menuAdminTugas'   => 'active',
            'tugas'            => Tugas::with('user','tugas')->findOrFail($id),
            'user'             => User::where('jabatan', 'Karyawan')->get(),
            'daftartugas'      => DaftarTugas::all()          
        ];
        // dd($data);
        return view('admin/tugas/update',$data);
    }

    public function update(Request $request, $id){
        $request->validate([
            'user_id'          => 'required',
            'keterangan'       => 'required',
            'tugas_id'         => 'required',
            'tanggal_mulai'    => 'required',
            'tanggal_selesai'  => 'required',
        ],[
            'user_id'                     => 'Nama Tidak Boleh Kosong',
            'keterangan.required'         => 'Keterangan Tidak Boleh Kosong',
            'tugas_id.required'           => 'Tugas Tidak Boleh Kosong',
            'tanggal_mulai.required'      => 'Tanggal Mulai Tidak Boleh Kosong',
            'tanggal_selesai.required'    => 'Tanggal Selesai Tidak Boleh Kosong',
        ]);

        $tugas = Tugas::findOrFail($id);
        $tugas->user_id           = $request->user_id;
        $tugas->keterangan          = $request->keterangan;
        $tugas->tugas_id           = $request->tugas_id;
        $tugas->tanggal_mulai   = $request->tanggal_mulai;
        $tugas->tanggal_selesai = $request->tanggal_selesai;
        $tugas->save();

        return redirect()->route('tugas')->with('success', 'Data Berhasil Di Edit');
    }
    
    public function updatestatus(Request $request,$id){
        $tugas = Tugas::findOrFail($id);
        $request->validate([
            'alasan' => 'nullable|string',
            'status' => 'required|in:ditolak,diterima,disetujui,menunggu'
        ]);

        if ($request->status == 'ditolak') {
            $user = User::where('id', Auth::id())->first    ();

            $user->is_tugas = false;
            $user->save();
        }

        $tugas->alasan = $request->alasan ?? '';
        $tugas->status = $request->status;

        $tugas->update();

        return redirect()->back()->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id){
        $tugas = Tugas::findOrFail($id);
        $tugas->delete();

        $user = User::where('id',$tugas->user_id)->first();
        $user->is_tugas = false;
        $user->save();

        return redirect()->route('tugas')->with('success', 'Data Berhasil Di Hapus');
    }

    public function excel(){
        $filename = now()->format('d-m-Y_H.i.s');
        return Excel::download(new TugasExport, 'DataTugas_'.$filename.'.xlsx');
    }

    public function pdf(){
        $user = Auth::user();
        $filename = now()->format('d-m-Y_H.i.s');

        // ADMIN
        if ($user->jabatan == 'Admin') {

            $data = [
                'tugas'   => Tugas::with('user')->get(),
                'tanggal' => now()->format('d-m-Y'),
                'jam'     => now()->format('H.i.s'),
            ];

            $pdf = Pdf::loadView('admin/tugas/pdf', $data);
            return $pdf->setPaper('a4', 'landscape')->download('DataTugas_'.$filename.'.pdf');
        } else {

        // KARYAWAN
        $tugas = Tugas::with('user')->where('user_id', $user->id)->first();

        // CEK jika belum ada tugas
        if (!$tugas) {
            return redirect()->back()->with('error', 'Tugas belum ada, jadi tidak bisa membuat PDF.');
        }

        $data = [
            'tanggal' => now()->format('d-m-Y'),
            'jam'     => now()->format('H.i.s'),
            'tugas'   => $tugas,
        ];


        $pdf = Pdf::loadView('karyawan/tugas/pdf', $data);
        return $pdf->setPaper('a4', 'portrait')->download('DataTugas_'.$filename.'.pdf');
    }
}
}
