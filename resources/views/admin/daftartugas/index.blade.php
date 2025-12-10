@extends('layouts/app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-plus mr-2"></i>
        {{ $title }}
    </h1>
    
    <div class="card">
        <div class="card-header bg-primary">        
            
        </div>
        <div class="card-body">
            <form action="{{ route('daftartugasStore') }}" method="post">
                @csrf

                <div class="row mb-2">
                    <div class="col-xl-12 mb-1">
                        <label class="form-label">
                            <span class="text-danger">*</span> Tugas :
                        </label>
                        <input name="tugas" class="form-control @error('tugas') is-invalid @enderror">
                        @error('tugas')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div>
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fas fa-save mr-2"></i>
                        Simpan
                    </button>
                </div>
             </form>

        </div>
    </div>   
@endsection
