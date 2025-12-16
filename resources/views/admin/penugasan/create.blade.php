@extends('layouts.app')

@section('content')
  <div class="page-header">
    <h1><i class="fas fa-user-check"></i> Buat Penugasan</h1>
    <p class="text-muted">Tugaskan petugas untuk permintaan penjemputan</p>
  </div>

  <div class="row">
    <div class="col-lg-6">
      <div class="table-card">
        <div class="table-card-header">
          <h5>Form Penugasan Baru</h5>
        </div>
        <div style="padding: 20px;">
          <form method="POST" action="{{ route('admin.penugasan.store') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-trash-alt"></i> Permintaan Penjemputan</label>
              <select name="penjemputan_id" class="form-select @error('penjemputan_id') is-invalid @enderror" required>
                <option value="">-- Pilih Permintaan --</option>
                @foreach($penjemputans as $p)
                  <option value="{{ $p->id }}" {{ $selectedPenjemputan && $selectedPenjemputan->id === $p->id ? 'selected' : '' }}>
                    #{{ $p->id }} - {{ $p->warga->user->name ?? '-' }} ({{ $p->wilayah->nama_wilayah ?? '-' }})
                  </option>
                @endforeach
              </select>
              @error('penjemputan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-user-tie"></i> Petugas</label>
              <select name="petugas_id" class="form-select @error('petugas_id') is-invalid @enderror" required>
                <option value="">-- Pilih Petugas --</option>
                @foreach($petugas as $pt)
                  <option value="{{ $pt->id }}">{{ $pt->user->name ?? $pt->nama }}</option>
                @endforeach
              </select>
              @error('petugas_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-calendar"></i> Tanggal Tugas (Opsional)</label>
              <input type="date" name="tanggal_tugas" class="form-control @error('tanggal_tugas') is-invalid @enderror">
              @error('tanggal_tugas')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-grid gap-2">
              <button class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
              <a href="{{ route('admin.penugasan.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
