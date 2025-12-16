@extends('layouts.app')

@section('content')
  <div class="page-header">
    <h1><i class="fas fa-chart-line"></i> Dashboard Petugas</h1>
    <p class="text-muted">Kelola tugas penjemputan sampah Anda</p>
  </div>

  <!-- Stat Cards -->
  <div class="row mb-4">
    <div class="col-md-6 col-lg-3 mb-3">
      <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-tasks"></i></div>
        <div class="stat-info">
          <p class="stat-label">Total Tugas</p>
          <h5 class="stat-number">{{ $totalTugas }}</h5>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
      <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-hourglass text-warning"></i></div>
        <div class="stat-info">
          <p class="stat-label">Tertunda</p>
          <h5 class="stat-number">{{ $tugasTertunda }}</h5>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
      <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-check-circle text-success"></i></div>
        <div class="stat-info">
          <p class="stat-label">Selesai</p>
          <h5 class="stat-number">{{ $tugasSelesai }}</h5>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-3">
      <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-history"></i></div>
        <div class="stat-info">
          <p class="stat-label">Riwayat</p>
          <h5 class="stat-number">{{ $tugasDiamati ?? '0' }}</h5>
        </div>
      </div>
    </div>
  </div>

  <!-- Tugas Saat Ini -->
  <div class="table-card">
    <div class="table-card-header">
      <h5><i class="fas fa-list"></i> Tugas Aktif</h5>
    </div>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>#</th>
            <th><i class="fas fa-user"></i> Warga</th>
            <th><i class="fas fa-map-marker-alt"></i> Wilayah</th>
            <th><i class="fas fa-calendar"></i> Tanggal</th>
            <th><i class="fas fa-info-circle"></i> Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tugas as $t)
            <tr>
              <td><strong>#{{ $t->penjemputan->id }}</strong></td>
              <td>{{ $t->penjemputan->warga->user->name ?? '-' }}</td>
              <td>{{ $t->penjemputan->wilayah->nama_wilayah ?? '-' }}</td>
              <td>{{ \Carbon\Carbon::parse($t->penjemputan->tanggal_penjemputan)->format('d/m/Y H:i') }}</td>
              <td>
                @if($t->penjemputan->status === 'dijadwalkan')
                  <span class="badge bg-warning"><i class="fas fa-calendar-check"></i> Dijadwalkan</span>
                @elseif($t->penjemputan->status === 'selesai')
                  <span class="badge bg-success"><i class="fas fa-check-circle"></i> Selesai</span>
                @else
                  <span class="badge bg-secondary"><i class="fas fa-question-circle"></i> {{ $t->penjemputan->status }}</span>
                @endif
              </td>
              <td>
                <a href="{{ route('petugas.detail', $t->penjemputan) }}" class="btn btn-sm btn-info" title="Detail">
                  <i class="fas fa-eye"></i>
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-5">
                <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                Belum ada tugas aktif
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
