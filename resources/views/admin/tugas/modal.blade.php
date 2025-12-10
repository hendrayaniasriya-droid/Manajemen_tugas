<!-- Modal Delete -->
<div class="modal fade" id="modalTugasDestroy{{$item->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="exampleModalLabel">Hapus {{ $title }} ?</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" class="text-white">&times;</span>
        </button>
      </div>
     
      <div class="modal-body text-left">

        <div class="row">
            <div class="col-6">
                Nama 
            </div>
            <div class="col-6">
                : {{ $item->user->nama }}
            </div>
            </div>    
            
            <div class="row">
            <div class="col-6">
                Email 
            </div>
            <div class="col-6">
                : 
                <span class="badge badge-primary">
                    {{ $item->user->email }}
                </span>
            </div>
            </div>  

             <div class="row">
            <div class="col-6">
                Jabatan 
            </div>
            <div class="col-6">
                : 
                  <span class="badge badge-info">
                    {{ $item->user->jabatan }}
                  </span>
            </div>

        <div class="col-6">
                Status 
            </div>
            <div class="col-6">
                :                
                  <span class="badge badge-{{ 
                      $item->status === 'diterima' ? 'success' :
                      ($item->status === 'menunggu' ? 'warning' : 'danger')
                  }}">
                      {{
                          $item->status === 'diterima' ? 'Diterima' :
                          ($item->status === 'menunggu' ? 'Menunggu' : 'Ditolak')
                      }}
                  </span>
            </div>
            @if($item->status == 'ditolak')
              <div class="col-6">
                  Alasan Ditolak 
              </div>
              <div class="col-6">
                : {{ $item->alasan }}
            </div>
            @endif
        </div>
    
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
           <i class="fas fa-times"></i> 
           Tutup 
        </button>
        <form action="{{ route('tugasDestroy',$item->id) }}" method="post">
          @csrf 
          @method('delete')
        <button type="submit" class="btn btn-danger btn-sm">
            <i class="fas fa-trash"></i> 
            Hapus
        </button>
        </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Show -->
<div class="modal fade" id="modalTugasShow{{ $item->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="exampleModalLabel">Detail {{ $title }}</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true" class="text-white">&times;</span>
        </button>
      </div>
      <div class="modal-body text-left">

        <div class="row">
            <div class="col-6">
                Nama 
            </div>
            <div class="col-6">
                : {{ $item->user->nama }}
            </div>
            </div>    
            
            <div class="row">
            <div class="col-6">
                Email 
            </div>
            <div class="col-6">
                : 
                <span class="badge badge-primary">
                    {{ $item->user->email }}
                </span>
            </div>
            </div>  
            
            <div class="row">
            <div class="col-6">
                Jabatan 
            </div>
            <div class="col-6">
                : 
                  <span class="badge badge-info">
                    {{ $item->user->jabatan }}
                  </span>
            </div>
            
            <div class="col-6">
                Status 
            </div>
            <div class="col-6">
                :                
                  <span class="badge badge-{{ 
                      $item->status === 'diterima' ? 'success' :
                      ($item->status === 'menunggu' ? 'warning' : 'danger')
                  }}">
                      {{
                          $item->status === 'diterima' ? 'Diterima' :
                          ($item->status === 'menunggu' ? 'Menunggu' : 'Ditolak')
                      }}
                  </span>
            </div>
            @if($item->status == 'ditolak')
              <div class="col-6">
                  Alasan Ditolak 
              </div>
              <div class="col-6">
                : {{ $item->alasan }}
            </div>
                <div class="row mt-2">
                      <div class="flex justify-between gap-2 ml-4 mt-2">
                        <form action="{{route('updatestatus', $item->id)}}" method="POST">
                          @method('PUT')
                          @csrf
                         <button name="status" value="disetujui" class="btn btn-sm btn-danger">
                            <i class="fas fa-check"></i> Setujui
                        </button> 
                        <button name="status" value="menunggu" class="btn btn-sm btn-success">
                            <i class="fas fa-retweet"></i> 
                          Menugaskan Kembali
                        </button> 
                    </form>
                      </div>
                </div>
            @endif
        </div>  

        </div>
      </div>
    </div>
  </div>
</div>