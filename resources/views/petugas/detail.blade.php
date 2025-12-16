@extends('layouts.app')

@section('content')
  <div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h1><i class="fas fa-trash-alt"></i> Detail Tugas Penjemputan #{{ $penjemputan->id }}</h1>
        <p class="text-muted">Kelola tugas penjemputan sampah</p>
      </div>
      <a href="{{ route('petugas.dashboard') }}" class="btn btn-secondary"><i class="fas fa-undo"></i> Kembali</a>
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
            <div class="col-12 mb-0">
              <p class="text-muted mb-1"><i class="fas fa-sticky-note"></i> Catatan</p>
              <p>{{ $penjemputan->catatan ?? '<em class="text-muted">-</em>' }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Bukti Penjemputan -->
      <div class="table-card">
        <div class="table-card-header">
          <h5><i class="fas fa-images"></i> Bukti Penjemputan</h5>
        </div>
        <div style="padding: 20px;">
          @if($penjemputan->bukti->count())
            <div class="row g-3 mb-4">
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
          @endif

          <!-- Form Upload Bukti -->
          @if($penjemputan->status !== 'selesai')
            <div class="border-top pt-4 mt-4">
              <h6 class="mb-3"><i class="fas fa-camera"></i> Tambah Bukti Foto</h6>
              <form method="POST" action="{{ route('petugas.bukti.store', $penjemputan) }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                  <label class="form-label"><i class="fas fa-image"></i> Foto</label>
                  <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*" required>
                  @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                  <label class="form-label"><i class="fas fa-sticky-note"></i> Keterangan (Opsional)</label>
                  <textarea name="catatan" class="form-control @error('catatan') is-invalid @enderror" rows="2">{{ old('catatan') }}</textarea>
                  @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Upload Foto</button>
              </form>
            </div>
          @endif
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <!-- Status Penjemputan -->
      <div class="table-card mb-3">
        <div class="table-card-header">
          <h5><i class="fas fa-info-circle"></i> Status Tugas</h5>
        </div>
        <div style="padding: 20px;">
          <div class="mb-4">
            <p class="text-muted mb-2">Status Saat Ini</p>
            @if($penjemputan->status === 'dijadwalkan')
              <span class="badge bg-warning" style="font-size: 14px; padding: 8px 12px;"><i class="fas fa-calendar-check"></i> Dijadwalkan</span>
            @elseif($penjemputan->status === 'selesai')
              <span class="badge bg-success" style="font-size: 14px; padding: 8px 12px;"><i class="fas fa-check-circle"></i> Selesai</span>
            @else
              <span class="badge bg-secondary" style="font-size: 14px; padding: 8px 12px;">{{ $penjemputan->status }}</span>
            @endif
          </div>

          @if($penjemputan->status !== 'selesai')
            <form method="POST" action="{{ route('petugas.updateStatus', $penjemputan) }}">
              @csrf
              <div class="mb-3">
                <label class="form-label"><i class="fas fa-list"></i> Ubah Status</label>
                <select name="status" class="form-select">
                  <option value="dijadwalkan" {{ $penjemputan->status === 'dijadwalkan' ? 'selected' : '' }}>Dijadwalkan</option>
                  <option value="selesai">Selesai</option>
                </select>
              </div>
              <button type="submit" class="btn btn-success w-100"><i class="fas fa-save"></i> Update Status</button>
            </form>
          @else
            <p class="text-muted text-center py-3">
              <i class="fas fa-check-circle fa-2x text-success"></i><br>
              Tugas ini telah selesai
            </p>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection
