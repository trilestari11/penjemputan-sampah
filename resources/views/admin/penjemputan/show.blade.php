@extends('layouts.app')

@section('content')
  <div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h1><i class="fas fa-trash-alt"></i> Detail Permintaan #{{ $penjemputan->id }}</h1>
        <p class="text-muted">Kelola informasi dan status permintaan penjemputan</p>
      </div>
      <a href="{{ route('admin.penjemputan.index') }}" class="btn btn-secondary"><i class="fas fa-undo"></i> Kembali</a>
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
              <p class="text-muted mb-1"><i class="fas fa-user"></i> Nama Warga</p>
              <h6>{{ $penjemputan->warga->user->name ?? '-' }}</h6>
            </div>
            <div class="col-md-6 mb-4">
              <p class="text-muted mb-1"><i class="fas fa-envelope"></i> Email</p>
              <h6>{{ $penjemputan->warga->user->email ?? '-' }}</h6>
            </div>
            <div class="col-md-6 mb-4">
              <p class="text-muted mb-1"><i class="fas fa-phone"></i> No. HP</p>
              <h6>{{ $penjemputan->warga->no_hp ?? '-' }}</h6>
            </div>
            <div class="col-md-6 mb-4">
              <p class="text-muted mb-1"><i class="fas fa-map-pin"></i> Alamat</p>
              <h6>{{ $penjemputan->warga->alamat ?? '-' }}</h6>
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
            <div class="col-12 mb-0">
              <p class="text-muted mb-1"><i class="fas fa-sticky-note"></i> Catatan</p>
              <p>{{ $penjemputan->catatan ?? '<em class="text-muted">-</em>' }}</p>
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
      @endif
    </div>

    <div class="col-lg-4">
      <!-- Ubah Status -->
      <div class="table-card mb-3">
        <div class="table-card-header">
          <h5><i class="fas fa-edit"></i> Ubah Status</h5>
        </div>
        <div style="padding: 20px;">
          <form method="POST" action="{{ route('admin.penjemputan.updateStatus', $penjemputan) }}">
            @csrf
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-list"></i> Status</label>
              <select name="status" class="form-select">
                <option value="menunggu" {{ $penjemputan->status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="dijadwalkan" {{ $penjemputan->status === 'dijadwalkan' ? 'selected' : '' }}>Dijadwalkan</option>
                <option value="dijemput" {{ $penjemputan->status === 'dijemput' ? 'selected' : '' }}>Dijemput</option>
                <option value="selesai" {{ $penjemputan->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="batal" {{ $penjemputan->status === 'batal' ? 'selected' : '' }}>Batal</option>
              </select>
            </div>
            <button class="btn btn-primary w-100"><i class="fas fa-save"></i> Simpan</button>
          </form>
        </div>
      </div>

      <!-- Penugasan Petugas -->
      <div class="table-card">
        <div class="table-card-header">
          <h5><i class="fas fa-user-tie"></i> Penugasan Petugas</h5>
        </div>
        <div style="padding: 20px;">
          @if($penjemputan->penugasan)
            <div class="mb-3">
              <p class="text-muted mb-1"><i class="fas fa-user-tie"></i> Petugas</p>
              <h6>{{ $penjemputan->penugasan->petugas->user->name ?? '-' }}</h6>
            </div>
            <div>
              <p class="text-muted mb-1"><i class="fas fa-calendar"></i> Tanggal Tugas</p>
              <h6>{{ $penjemputan->penugasan->tanggal_tugas ?? '-' }}</h6>
            </div>
          @else
            @if($penjemputan->status === 'menunggu')
              <p class="text-muted mb-3"><i class="fas fa-info-circle"></i> Belum ada penugasan untuk permintaan ini.</p>
              <a href="{{ route('admin.penugasan.create', ['penjemputan_id' => $penjemputan->id]) }}" class="btn btn-success w-100">
                <i class="fas fa-plus"></i> Buat Penugasan
              </a>
            @else
              <p class="text-muted"><i class="fas fa-check-circle"></i> Belum ada penugasan</p>
            @endif
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection
