@extends('layouts.app')

@section('content')
  <div class="page-header">
    <h1><i class="fas fa-chart-line"></i> Dashboard Admin</h1>
    <p class="text-muted">Ringkasan sistem penjemputan sampah</p>
  </div>

  <!-- Statistik Cards -->
  <div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
      <div class="stat-card primary">
        <div class="stat-card-icon"><i class="fas fa-users"></i></div>
        <div class="stat-card-title">Total Users</div>
        <div class="stat-card-number">{{ $counts['users'] }}</div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="stat-card success">
        <div class="stat-card-icon"><i class="fas fa-person"></i></div>
        <div class="stat-card-title">Warga</div>
        <div class="stat-card-number">{{ $counts['warga'] }}</div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="stat-card warning">
        <div class="stat-card-icon"><i class="fas fa-briefcase"></i></div>
        <div class="stat-card-title">Petugas</div>
        <div class="stat-card-number">{{ $counts['petugas'] }}</div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="stat-card danger">
        <div class="stat-card-icon"><i class="fas fa-exclamation-triangle"></i></div>
        <div class="stat-card-title">Menunggu Verifikasi</div>
        <div class="stat-card-number">{{ $counts['penjemputan_menunggu'] }}</div>
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="row mb-4">
    <div class="col-lg-12">
      <div class="table-card">
        <div class="table-card-header">
          <h5><i class="fas fa-lightning-bolt"></i> Aksi Cepat</h5>
        </div>
        <div style="padding: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
          <a href="{{ route('admin.penjemputan.index') }}" class="btn btn-primary">
            <i class="fas fa-eye"></i> Lihat Permintaan
          </a>
          <a href="{{ route('admin.penugasan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Buat Penugasan
          </a>
          <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Tambah User
          </a>
          <a href="{{ route('admin.wilayah.index') }}" class="btn btn-secondary">
            <i class="fas fa-map-marker-alt"></i> Kelola Wilayah
          </a>
          <a href="{{ route('admin.jenis_sampah.index') }}" class="btn btn-secondary">
            <i class="fas fa-recycle"></i> Kelola Jenis Sampah
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent Penjemputan -->
  <div class="row">
    <div class="col-lg-12">
      <div class="table-card">
        <div class="table-card-header">
          <h5><i class="fas fa-history"></i> Permintaan Terbaru</h5>
          <a href="{{ route('admin.penjemputan.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>#</th>
                <th><i class="fas fa-user"></i> Warga</th>
                <th><i class="fas fa-map-marker-alt"></i> Wilayah</th>
                <th><i class="fas fa-leaf"></i> Jenis Sampah</th>
                <th><i class="fas fa-calendar"></i> Tanggal</th>
                <th><i class="fas fa-info-circle"></i> Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($recent as $r)
                <tr>
                  <td><strong>#{{ $r->id }}</strong></td>
                  <td>{{ $r->warga->user->name ?? '-' }}</td>
                  <td>{{ $r->wilayah->nama_wilayah ?? '-' }}</td>
                  <td>{{ $r->jenisSampah->nama_jenis ?? '-' }}</td>
                  <td>{{ \Carbon\Carbon::parse($r->tanggal_penjemputan)->format('d M Y') }}</td>
                  <td>
                    <span class="badge bg-{{ $r->status === 'menunggu' ? 'danger' : ($r->status === 'dijadwalkan' ? 'warning' : ($r->status === 'selesai' ? 'success' : 'secondary')) }}">
                      <i class="fas fa-{{ $r->status === 'menunggu' ? 'clock' : ($r->status === 'dijadwalkan' ? 'calendar-check' : ($r->status === 'selesai' ? 'check-circle' : 'circle')) }}"></i>
                      {{ ucfirst($r->status) }}
                    </span>
                  </td>
                  <td>
                    <a href="{{ route('admin.penjemputan.show', $r) }}" class="btn btn-sm btn-outline-primary">
                      <i class="fas fa-eye"></i> Detail
                    </a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="text-center text-muted py-4">
                    <i class="fas fa-inbox"></i> Belum ada permintaan penjemputan
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection


