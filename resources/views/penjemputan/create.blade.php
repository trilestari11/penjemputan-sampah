@extends('layouts.app')

@section('content')
  <div class="page-header">
    <h1><i class="fas fa-plus-circle"></i> Buat Permintaan Penjemputan</h1>
    <p class="text-muted">Ajukan permintaan penjemputan sampah baru</p>
  </div>

  <div class="row">
    <div class="col-lg-6">
      <div class="table-card">
        <div class="table-card-header">
          <h5>Form Permintaan Penjemputan</h5>
        </div>
        <div style="padding: 20px;">
          <form method="POST" action="{{ route('penjemputan.store') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-map-marker-alt"></i> Wilayah</label>
              <select name="wilayah_id" class="form-select @error('wilayah_id') is-invalid @enderror" required>
                <option value="">-- Pilih Wilayah --</option>
                @foreach($wilayah as $w)
                  <option value="{{ $w->id }}" {{ old('wilayah_id') == $w->id ? 'selected' : '' }}>{{ $w->nama_wilayah }}</option>
                @endforeach
              </select>
              @error('wilayah_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-leaf"></i> Jenis Sampah</label>
              <select name="jenis_sampah_id" class="form-select @error('jenis_sampah_id') is-invalid @enderror" required>
                <option value="">-- Pilih Jenis Sampah --</option>
                @foreach($jenis as $j)
                  <option value="{{ $j->id }}" {{ old('jenis_sampah_id') == $j->id ? 'selected' : '' }}>{{ $j->nama_jenis }}</option>
                @endforeach
              </select>
              @error('jenis_sampah_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-calendar"></i> Tanggal Penjemputan</label>
              <input type="date" name="tanggal_penjemputan" class="form-control @error('tanggal_penjemputan') is-invalid @enderror" value="{{ old('tanggal_penjemputan') }}" required>
              @error('tanggal_penjemputan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-sticky-note"></i> Catatan (Opsional)</label>
              <textarea name="catatan" class="form-control @error('catatan') is-invalid @enderror" rows="4">{{ old('catatan') }}</textarea>
              @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-grid gap-2">
              <button class="btn btn-primary"><i class="fas fa-paper-plane"></i> Kirim Permintaan</button>
              <a href="{{ route('penjemputan.index') }}" class="btn btn-secondary"><i class="fas fa-undo"></i> Batal</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
