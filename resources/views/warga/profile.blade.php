@extends('layouts.app')

@section('content')
  <div class="page-header">
    <h1><i class="fas fa-user"></i> Profil Saya</h1>
    <p class="text-muted">Kelola data profil pribadi Anda</p>
  </div>

  <div class="row">
    <div class="col-lg-6">
      <div class="table-card">
        <div class="table-card-header">
          <h5>Form Profil</h5>
        </div>
        <div style="padding: 20px;">
          <form method="POST" action="{{ route('warga.profile.update') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-user"></i> Nama</label>
              <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ auth()->user()->name }}" required>
              @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-envelope"></i> Email</label>
              <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ auth()->user()->email }}" required>
              @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-phone"></i> No. HP</label>
              <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ $warga->no_hp ?? '' }}" required>
              @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-map-pin"></i> Alamat</label>
              <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" required>{{ $warga->alamat ?? '' }}</textarea>
              @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-6">
      <div class="table-card">
        <div class="table-card-header">
          <h5>Informasi Akun</h5>
        </div>
        <div style="padding: 20px;">
          <div class="mb-4">
            <p class="text-muted mb-1"><i class="fas fa-user"></i> Username</p>
            <h6>{{ auth()->user()->name }}</h6>
          </div>
          <div class="mb-4">
            <p class="text-muted mb-1"><i class="fas fa-envelope"></i> Email</p>
            <h6>{{ auth()->user()->email }}</h6>
          </div>
          <div class="mb-4">
            <p class="text-muted mb-1"><i class="fas fa-tag"></i> Role</p>
            <h6><span class="badge bg-primary">{{ ucfirst(auth()->user()->role) }}</span></h6>
          </div>
          <div class="mb-0">
            <p class="text-muted mb-1"><i class="fas fa-calendar"></i> Bergabung Sejak</p>
            <h6>{{ auth()->user()->created_at->format('d/m/Y') }}</h6>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
