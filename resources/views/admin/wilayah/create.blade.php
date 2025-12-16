@extends('layouts.app')

@section('content')
  <div class="page-header">
    <h1><i class="fas fa-map-pin"></i> Tambah Wilayah</h1>
    <p class="text-muted">Buat area wilayah penjemputan baru</p>
  </div>

  <div class="row">
    <div class="col-lg-6">
      <div class="table-card">
        <div class="table-card-header">
          <h5>Form Tambah Wilayah</h5>
        </div>
        <div style="padding: 20px;">
          <form method="POST" action="{{ route('admin.wilayah.store') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-map-marker-alt"></i> Nama Wilayah</label>
              <input name="nama_wilayah" class="form-control @error('nama_wilayah') is-invalid @enderror" value="{{ old('nama_wilayah') }}" required>
              @error('nama_wilayah')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-align-left"></i> Deskripsi</label>
              <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4">{{ old('deskripsi') }}</textarea>
              @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-grid gap-2">
              <button class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
              <a href="{{ route('admin.wilayah.index') }}" class="btn btn-secondary"><i class="fas fa-undo"></i> Kembali</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
