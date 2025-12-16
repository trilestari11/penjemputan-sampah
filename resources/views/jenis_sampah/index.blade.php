@extends('layouts.app')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Jenis Sampah</h2>
    <a href="{{ route('jenis_sampah.create') }}" class="btn btn-primary">Tambah</a>
  </div>
  <table class="table">
    <thead><tr><th>#</th><th>Nama</th><th>Aksi</th></tr></thead>
    <tbody>
      @foreach($items as $it)
        <tr>
          <td>{{ $it->id }}</td>
          <td>{{ $it->nama_jenis }}</td>
          <td>
            <a href="{{ route('jenis_sampah.edit', $it) }}" class="btn btn-sm btn-secondary">Edit</a>
            <form method="POST" action="{{ route('jenis_sampah.destroy', $it) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
  {{ $items->links() }}
@endsection
