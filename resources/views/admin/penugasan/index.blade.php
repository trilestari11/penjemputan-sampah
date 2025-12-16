@extends('layouts.app')

@section('content')
  <div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h1><i class="fas fa-tasks"></i> Penugasan Petugas</h1>
        <p class="text-muted">Kelola penugasan penjemputan sampah</p>
      </div>
      <a href="{{ route('admin.penugasan.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Buat Penugasan</a>
    </div>
  </div>

  <div class="table-card">
    <div class="table-card-header">
      <h5>Daftar Penugasan</h5>
    </div>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>#</th>
            <th><i class="fas fa-trash-alt"></i> Penjemputan</th>
            <th><i class="fas fa-user"></i> Warga</th>
            <th><i class="fas fa-user-tie"></i> Petugas</th>
            <th><i class="fas fa-calendar"></i> Tanggal Tugas</th>
            <th><i class="fas fa-info-circle"></i> Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($items as $item)
            <tr>
              <td><strong>#{{ $item->id }}</strong></td>
              <td>#{{ $item->penjemputan->id }}</td>
              <td>{{ $item->penjemputan->warga->user->name ?? '-' }}</td>
              <td>{{ $item->petugas->user->name ?? $item->petugas->nama }}</td>
              <td>{{ $item->tanggal_tugas ?? '-' }}</td>
              <td>
                @if($item->penjemputan->status === 'menunggu')
                  <span class="badge bg-danger"><i class="fas fa-hourglass"></i> Menunggu</span>
                @elseif($item->penjemputan->status === 'dijadwalkan')
                  <span class="badge bg-warning"><i class="fas fa-calendar-check"></i> Dijadwalkan</span>
                @elseif($item->penjemputan->status === 'selesai')
                  <span class="badge bg-success"><i class="fas fa-check-circle"></i> Selesai</span>
                @else
                  <span class="badge bg-secondary"><i class="fas fa-question-circle"></i> {{ $item->penjemputan->status }}</span>
                @endif
              </td>
              <td>
                <a href="{{ route('admin.penugasan.show', $item) }}" class="btn btn-sm btn-info" title="Detail">
                  <i class="fas fa-eye"></i>
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center text-muted py-5">
                <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                Belum ada penugasan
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
