@extends('layouts.app')

@section('content')
  <div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h1><i class="fas fa-history"></i> Riwayat Tugas</h1>
        <p class="text-muted">Lihat semua tugas yang telah Anda selesaikan</p>
      </div>
      <a href="{{ route('petugas.dashboard') }}" class="btn btn-secondary"><i class="fas fa-undo"></i> Kembali</a>
    </div>
  </div>

  <div class="table-card">
    <div class="table-card-header">
      <h5>Daftar Riwayat Tugas</h5>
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
          @forelse($tugas as $t)
            <tr>
              <td><strong>#{{ $t->penjemputan->id }}</strong></td>
              <td>{{ $t->penjemputan->warga->user->name ?? '-' }}</td>
              <td>{{ $t->penjemputan->wilayah->nama_wilayah ?? '-' }}</td>
              <td>{{ $t->penjemputan->jenisSampah->nama_jenis ?? '-' }}</td>
              <td>{{ \Carbon\Carbon::parse($t->penjemputan->tanggal_penjemputan)->format('d/m/Y H:i') }}</td>
              <td>
                @if($t->penjemputan->status === 'selesai')
                  <span class="badge bg-success"><i class="fas fa-check-circle"></i> Selesai</span>
                @elseif($t->penjemputan->status === 'dijadwalkan')
                  <span class="badge bg-warning"><i class="fas fa-calendar-check"></i> Dijadwalkan</span>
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
              <td colspan="7" class="text-center text-muted py-5">
                <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                Belum ada riwayat tugas
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3">
    {{ $tugas->links() }}
  </div>
@endsection
