@extends('layouts/app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-tasks mr-2"></i>
        {{ $title }}
    </h1>
    
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between">
             <div class="mb-1 mr-2">        
        
            </div>
             <div>        
                @if (auth()->user()->is_tugas == true)
                <a href="{{ route('tugasPdfKaryawan') }}" class="btn btn-sm btn-danger">
                   <i class="fas fa-file-excel mr-2"></i>
                    PDF 
                </a>
                @endif
    
            </div>

        </div>
       <div class="card-body">
       <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                                    <thead class="bg-primary text-white">
                                        <tr class="text-center">
                                            <th>No</th>
                                            <th>Nama Pemberi Tugas</th>
                                            <th>Tugas</th>
                                            <th>Keterangan</th>
                                            <th>Tanggal Mulai</th>
                                            <th>Tanggal Selesai</th>
                                            <th>
                                                <i class="fas fa-cog"></i>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       @foreach ($tugas as $item)
                                             <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td>{{ $item->admin->nama }}</td>
                                                <td>{{ $item->tugas->tugas }}</td>
                                                <td>{{ $item->keterangan }}</td>
                                                <td class="text-center">
                                                    <span class="badge badge-info">
                                                        {{ $item->tanggal_mulai }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge badge-info">
                                                        {{ $item->tanggal_selesai }}
                                                    </span>
                                                </td>

                                                <td class="text-center">
                                                    <button class="btn btn-sm btn-info" data-toggle="modal" data-target="#modalTugasShow{{ $item->id }}">
                                                        <i class="fas fa-eye"></i>
                                                        
                                                    </button>
                                                    @if($item->status == 'menunggu')
                                                                <button onclick="openFormDialog({{ $item->id }})" class="btn btn-sm btn-danger">
                                                                    <i class="fas fa-times"></i>
                                                                </button> 
                                                                <button onclick="openFormApproveDialog({{ $item->id }})" class="btn btn-sm btn-success mt-1">
                                                                    <i class="fas fa-check"></i>
                                                                </button> 
                                                    @endif
                                                    @include('karyawan/tugas/modal')         
                                                </td>
                                             </tr>
                                       @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
</div> 
<script>
function openFormDialog(id) {
    Swal.fire({
        title: 'Alasan',
        html:`
        <textarea
        id="swal-textarea"
        class="swal2-textarea"
        placeholder="Masukan Alasan Anda di sini.."></textarea>
        `,
        showCancelButton: true,
        confirmButtonText: 'Submit',
        cancelButtonText: 'Cancel',
    
        focusConfirm: false,
        preConfirm: () => {
            const textarea = document.getElementById('swal-textarea');
            const value = textarea.value.trim();

        if (!value) {
            Swal.showValidationMessage('Textarea tidak boleh kosong!');
            return false;
        }  
        
        return value;
        }

    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/updatestatus/' + id;

            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);

            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'PUT';
            form.appendChild(methodInput);

            const textareaInput = document.createElement('input');
            textareaInput.type = 'hidden';
            textareaInput.name = 'alasan';
            textareaInput.value = result.value;
            form.appendChild(textareaInput);
            
            const statusInput = document.createElement('input');
            statusInput.type = 'hidden';
            statusInput.name = 'status';
            statusInput.value = 'ditolak';
            form.appendChild(statusInput);

            document.body.appendChild(form);
            form.submit();
        }
    });
}      
function openFormApproveDialog(id) {
    Swal.fire({
        title: 'Yakin?',
        icon: 'success',
        showCancelButton: true,
        confirmButtonText: 'Submit',
        cancelButtonText: 'Cancel',
    
        focusConfirm: false,

    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/updatestatus/' + id;

            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);

            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'PUT';
            form.appendChild(methodInput);

            const statusInput = document.createElement('input');
            statusInput.type = 'hidden';
            statusInput.name = 'status';
            statusInput.value = 'diterima';
            form.appendChild(statusInput);

            document.body.appendChild(form);
            form.submit();
        }
    });
}      
</script>    
@endsection      
