@extends('layouts.app')

@section('content')
  <div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h1><i class="fas fa-leaf"></i> Jenis Sampah</h1>
        <p class="text-muted">Kelola kategori jenis sampah</p>
      </div>
      <a href="{{ route('admin.jenis_sampah.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Jenis</a>
    </div>
  </div>

  <div class="table-card">
    <div class="table-card-header">
      <h5>Daftar Jenis Sampah</h5>
    </div>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>#</th>
            <th><i class="fas fa-leaf"></i> Nama Jenis</th>
            <th><i class="fas fa-align-left"></i> Deskripsi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($items as $item)
            <tr>
              <td><strong>#{{ $item->id }}</strong></td>
              <td>{{ $item->nama_jenis }}</td>
              <td>{{ Str::limit($item->deskripsi, 50) }}</td>
              <td>
                <a href="{{ route('admin.jenis_sampah.edit', $item) }}" class="btn btn-sm btn-warning" title="Edit">
                  <i class="fas fa-edit"></i>
                </a>
                <form method="POST" action="{{ route('admin.jenis_sampah.destroy', $item) }}" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')" title="Hapus">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center text-muted py-5">
                <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                Belum ada jenis sampah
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
