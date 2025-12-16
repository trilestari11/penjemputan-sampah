@extends('layouts.app')

@section('content')
  <div class="page-header">
    <h1><i class="fas fa-plus-circle"></i> Tambah Jenis Sampah</h1>
    <p class="text-muted">Buat kategori jenis sampah baru</p>
  </div>

  <div class="row">
    <div class="col-lg-6">
      <div class="table-card">
        <div class="table-card-header">
          <h5>Form Tambah Jenis Sampah</h5>
        </div>
        <div style="padding: 20px;">
          <form method="POST" action="{{ route('admin.jenis_sampah.store') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-leaf"></i> Nama Jenis Sampah</label>
              <input name="nama_jenis" class="form-control @error('nama_jenis') is-invalid @enderror" value="{{ old('nama_jenis') }}" required>
              @error('nama_jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-align-left"></i> Deskripsi</label>
              <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4">{{ old('deskripsi') }}</textarea>
              @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-grid gap-2">
              <button class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
              <a href="{{ route('admin.jenis_sampah.index') }}" class="btn btn-secondary"><i class="fas fa-undo"></i> Kembali</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
