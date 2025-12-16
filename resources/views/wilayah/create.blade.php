@extends('layouts.app')

@section('content')
  <h2>Tambah Wilayah</h2>
  <form method="POST" action="{{ route('wilayah.store') }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Nama Wilayah</label>
      <input name="nama_wilayah" class="form-control" required>
    </div>
    <button class="btn btn-primary">Simpan</button>
  </form>
@endsection
