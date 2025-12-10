<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function admin(){
        return $this->belongsTo(User::class, 'admin_id');
    }
    public function tugas(){
        return $this->belongsTo(DaftarTugas::class, 'tugas_id');
    }
}
