<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $data = [
            'users' => User::with(['tugas' => function($query) {
                $query->with('tugas')
                    ->where('tanggal_selesai', '>=', Carbon::today())
                    ->where(function($q) {
                        $q->where('is_sudah', '!=', 1)
                          ->orWhereNull('is_sudah');
                    })
                    ->latest();
            }])
            ->where('jabatan', 'Karyawan')
            ->when($search, function($query) use ($search) {
                $query->where('nama', 'like', '%' . $search . '%');
            })
            ->paginate(5)
        ];
        
        return view('welcome', $data);
    }
}