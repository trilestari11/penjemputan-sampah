@extends('layouts.app')

@section('content')
  <div class="page-header">
    <h1><i class="fas fa-trash-alt"></i> Permintaan Penjemputan</h1>
    <p class="text-muted">Kelola semua permintaan penjemputan sampah</p>
  </div>

  <div class="table-card">
    <div class="table-card-header">
      <h5>Daftar Permintaan</h5>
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
            <th><i class="fas fa-user-tie"></i> Petugas</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($items as $item)
            <tr>
              <td><strong>#{{ $item->id }}</strong></td>
              <td>{{ $item->warga->user->name ?? '-' }}</td>
              <td>{{ $item->wilayah->nama_wilayah ?? '-' }}</td>
              <td>{{ $item->jenisSampah->nama_jenis ?? '-' }}</td>
              <td>{{ \Carbon\Carbon::parse($item->tanggal_penjemputan)->format('d/m/Y H:i') }}</td>
              <td>
                @if($item->status === 'menunggu')
                  <span class="badge bg-danger"><i class="fas fa-hourglass"></i> Menunggu</span>
                @elseif($item->status === 'dijadwalkan')
                  <span class="badge bg-warning"><i class="fas fa-calendar-check"></i> Dijadwalkan</span>
                @elseif($item->status === 'selesai')
                  <span class="badge bg-success"><i class="fas fa-check-circle"></i> Selesai</span>
                @else
                  <span class="badge bg-secondary"><i class="fas fa-question-circle"></i> {{ $item->status }}</span>
                @endif
              </td>
              <td>{{ $item->penugasan->petugas->user->name ?? '<em class="text-muted">-</em>' }}</td>
              <td>
                <a href="{{ route('admin.penjemputan.show', $item) }}" class="btn btn-sm btn-info" title="Detail">
                  <i class="fas fa-eye"></i>
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center text-muted py-5">
                <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                Belum ada permintaan penjemputan
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3">
    {{ $items->links() }}
  </div>
@endsection
