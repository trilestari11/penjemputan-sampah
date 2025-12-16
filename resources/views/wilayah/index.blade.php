@extends('layouts.app')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Wilayah</h2>
    <a href="{{ route('wilayah.create') }}" class="btn btn-primary">Tambah</a>
  </div>
  <table class="table">
    <thead><tr><th>#</th><th>Nama</th><th>Aksi</th></tr></thead>
    <tbody>
      @foreach($wilayah as $w)
        <tr>
          <td>{{ $w->id }}</td>
          <td>{{ $w->nama_wilayah }}</td>
          <td>
            <a href="{{ route('wilayah.edit', $w) }}" class="btn btn-sm btn-secondary">Edit</a>
            <form method="POST" action="{{ route('wilayah.destroy', $w) }}" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
  {{ $wilayah->links() }}
@endsection
