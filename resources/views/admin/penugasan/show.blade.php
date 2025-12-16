@extends('layouts.app')

@section('content')
  <div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h1><i class="fas fa-tasks"></i> Detail Penugasan #{{ $penugasan->id }}</h1>
        <p class="text-muted">Informasi penugasan penjemputan</p>
      </div>
      <a href="{{ route('admin.penugasan.index') }}" class="btn btn-secondary"><i class="fas fa-undo"></i> Kembali</a>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <div class="table-card">
        <div class="table-card-header">
          <h5><i class="fas fa-info-circle"></i> Informasi Penugasan</h5>
        </div>
        <div style="padding: 20px;">
          <div class="row">
            <div class="col-md-6 mb-4">
              <p class="text-muted mb-1"><i class="fas fa-trash-alt"></i> Penjemputan</p>
              <h6>#{{ $penugasan->penjemputan->id }}</h6>
            </div>
            <div class="col-md-6 mb-4">
              <p class="text-muted mb-1"><i class="fas fa-user"></i> Warga</p>
              <h6>{{ $penugasan->penjemputan->warga->user->name ?? '-' }}</h6>
            </div>
            <div class="col-md-6 mb-4">
              <p class="text-muted mb-1"><i class="fas fa-map-marker-alt"></i> Wilayah</p>
              <h6>{{ $penugasan->penjemputan->wilayah->nama_wilayah ?? '-' }}</h6>
            </div>
            <div class="col-md-6 mb-4">
              <p class="text-muted mb-1"><i class="fas fa-user-tie"></i> Petugas</p>
              <h6>{{ $penugasan->petugas->user->name ?? $penugasan->petugas->nama }}</h6>
            </div>
            <div class="col-md-6 mb-4">
              <p class="text-muted mb-1"><i class="fas fa-calendar"></i> Tanggal Tugas</p>
              <h6>{{ $penugasan->tanggal_tugas ?? '-' }}</h6>
            </div>
            <div class="col-md-6 mb-0">
              <p class="text-muted mb-1"><i class="fas fa-info-circle"></i> Status Penjemputan</p>
              <div>
                @if($penugasan->penjemputan->status === 'menunggu')
                  <span class="badge bg-danger"><i class="fas fa-hourglass"></i> Menunggu</span>
                @elseif($penugasan->penjemputan->status === 'dijadwalkan')
                  <span class="badge bg-warning"><i class="fas fa-calendar-check"></i> Dijadwalkan</span>
                @elseif($penugasan->penjemputan->status === 'selesai')
                  <span class="badge bg-success"><i class="fas fa-check-circle"></i> Selesai</span>
                @else
                  <span class="badge bg-secondary"><i class="fas fa-question-circle"></i> {{ $penugasan->penjemputan->status }}</span>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
