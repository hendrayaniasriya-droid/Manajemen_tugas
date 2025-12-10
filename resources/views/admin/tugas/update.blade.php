@extends('layouts/app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-plus mr-2"></i>
        {{ $title }}
    </h1>
    
    <div class="card">
        <div class="card-header bg-warning">        
            <a href="{{ route('tugas') }}" class="btn btn-sm btn-success">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali 
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('tugasUpdate', $tugas->id) }}" method="post">
                @csrf

                <div class="row mb-2">
                    <div class="col-xl-12">
                        <label class="form-label">
                            <span class="text-danger">*</span> Nama :
                        </label>
                        <select name="user_id" class="form-control @error('user_id') is-invalid @enderror">
                            <option selected disabled>--Pilih Nama--</option>
                            @foreach ($user as $item)
                                 <option value="{{ $item->id }}" {{$item->id == $tugas->user_id ? 'selected' : '' }}>{{ $item->nama }}</option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-xl-12 mb-1">
                        <label class="form-label">
                            <span class="text-danger">*</span> Tugas :
                        </label>
                        <select name="tugas_id" class="form-control @error('tugas_id') is-invalid @enderror">
                            <option selected disabled>--Pilih Tugas--</option>
                            @foreach ($daftartugas as $item)
                                 <option value="{{ $item->id }}" {{$item->id  == $tugas->tugas_id ? 'selected' : '' }}>{{ $item->tugas }}</option>
                            @endforeach
                        </select>
                        @error('tugas_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>


                <div class="row mb-2">
                    <div class="col-xl-12 mb-1">
                        <label class="form-label">
                            <span class="text-danger">*</span> Keterangan :
                        </label>
                        <textarea name="keterangan" rows="5" class="form-control @error('keterangan') is-invalid @enderror">{{ $tugas->keterangan }}</textarea>
                        @error('keterangan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="row mb-2">
                    <div class="col-xl-6 mb-1">
                        <label class="form-label">
                            <span class="text-danger">*</span> Tanggal Mulai :
                        </label>
                        <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ $tugas->tanggal_mulai }}">
                        @error('tanggal_mulai')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-xl-6 mb-1">
                        <label class="form-label">
                            <span class="text-danger">*</span> Tanggal Selesai :
                        </label>
                        <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror" value="{{ $tugas->tanggal_selesai }}">
                        @error('tanggal_selesai')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit mr-2"></i>
                        Edit
                    </button>
                </div>
             </form>

        </div>
    </div>   
@endsection
