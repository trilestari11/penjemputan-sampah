@extends('layouts.app')

@section('content')
  <div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h1><i class="fas fa-trash-alt"></i> Detail Permintaan #{{ $penjemputan->id }}</h1>
        <p class="text-muted">Informasi detail permintaan penjemputan Anda</p>
      </div>
      <a href="{{ route('penjemputan.index') }}" class="btn btn-secondary"><i class="fas fa-undo"></i> Kembali</a>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <!-- Informasi Permintaan -->
      <div class="table-card mb-4">
        <div class="table-card-header">
          <h5><i class="fas fa-info-circle"></i> Informasi Permintaan</h5>
        </div>
        <div style="padding: 20px;">
          <div class="row">
            <div class="col-md-6 mb-4">
              <p class="text-muted mb-1"><i class="fas fa-user"></i> Nama Anda</p>
              <h6>{{ $penjemputan->warga->user->name ?? '-' }}</h6>
            </div>
            <div class="col-md-6 mb-4">
              <p class="text-muted mb-1"><i class="fas fa-map-marker-alt"></i> Wilayah</p>
              <h6>{{ $penjemputan->wilayah->nama_wilayah ?? '-' }}</h6>
            </div>
            <div class="col-md-6 mb-4">
              <p class="text-muted mb-1"><i class="fas fa-leaf"></i> Jenis Sampah</p>
              <h6>{{ $penjemputan->jenisSampah->nama_jenis ?? '-' }}</h6>
            </div>
            <div class="col-md-6 mb-4">
              <p class="text-muted mb-1"><i class="fas fa-calendar"></i> Tanggal Penjemputan</p>
              <h6>{{ \Carbon\Carbon::parse($penjemputan->tanggal_penjemputan)->format('d/m/Y H:i') }}</h6>
            </div>
            <div class="col-md-6 mb-4">
              <p class="text-muted mb-1"><i class="fas fa-info-circle"></i> Status</p>
              <div>
                @if($penjemputan->status === 'menunggu')
                  <span class="badge bg-danger"><i class="fas fa-hourglass"></i> Menunggu</span>
                @elseif($penjemputan->status === 'dijadwalkan')
                  <span class="badge bg-warning"><i class="fas fa-calendar-check"></i> Dijadwalkan</span>
                @elseif($penjemputan->status === 'selesai')
                  <span class="badge bg-success"><i class="fas fa-check-circle"></i> Selesai</span>
                @else
                  <span class="badge bg-secondary"><i class="fas fa-question-circle"></i> {{ $penjemputan->status }}</span>
                @endif
              </div>
            </div>
            <div class="col-md-6 mb-0">
              <p class="text-muted mb-1"><i class="fas fa-user-tie"></i> Petugas</p>
              <h6>{{ $penjemputan->penugasan?->petugas?->user?->name ?? '<em class="text-muted">Belum ditugaskan</em>' }}</h6>
            </div>
            <div class="col-12 mt-3">
              <p class="text-muted mb-1"><i class="fas fa-sticky-note"></i> Catatan</p>
              <p>{{ $penjemputan->catatan ?? '<em class="text-muted">Tidak ada catatan</em>' }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Bukti Penjemputan -->
      @if($penjemputan->bukti->count())
        <div class="table-card">
          <div class="table-card-header">
            <h5><i class="fas fa-images"></i> Bukti Penjemputan</h5>
          </div>
          <div style="padding: 20px;">
            <div class="row g-3">
              @foreach($penjemputan->bukti as $b)
                <div class="col-md-4">
                  <div class="card border-0 shadow-sm">
                    <img src="{{ asset('storage/'.$b->foto) }}" class="card-img-top" alt="Bukti" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                      <small class="text-muted d-block">{{ $b->catatan ?? '-' }}</small>
                      <small class="text-muted d-block mt-2">{{ $b->created_at->format('d/m/Y H:i') }}</small>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      @else
        <div class="table-card">
          <div class="table-card-header">
            <h5><i class="fas fa-images"></i> Bukti Penjemputan</h5>
          </div>
          <div style="padding: 20px;">
            <p class="text-muted text-center py-4">
              <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
              Belum ada bukti penjemputan
            </p>
          </div>
        </div>
      @endif
    </div>
  </div>
@endsection
