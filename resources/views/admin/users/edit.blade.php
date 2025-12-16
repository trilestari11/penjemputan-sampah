@extends('layouts.app')

@section('content')
  <div class="page-header">
    <h1><i class="fas fa-user-edit"></i> Edit User</h1>
    <p class="text-muted">Ubah data pengguna</p>
  </div>

  <div class="row">
    <div class="col-lg-6">
      <div class="table-card">
        <div class="table-card-header">
          <h5>Form Edit User</h5>
        </div>
        <div style="padding: 20px;">
          <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-user"></i> Name</label>
              <input name="name" class="form-control @error('name') is-invalid @enderror" value="{{ $user->name }}" required>
              @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-envelope"></i> Email</label>
              <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ $user->email }}" required>
              @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-lock"></i> Password (kosong jika tidak diubah)</label>
              <input name="password" type="password" class="form-control @error('password') is-invalid @enderror">
              @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-check"></i> Confirm Password</label>
              <input name="password_confirmation" type="password" class="form-control">
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-tag"></i> Role</label>
              <select name="role" class="form-select @error('role') is-invalid @enderror">
                <option value="">-- Pilih Role --</option>
                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="petugas" {{ $user->role === 'petugas' ? 'selected' : '' }}>Petugas</option>
                <option value="warga" {{ $user->role === 'warga' ? 'selected' : '' }}>Warga</option>
              </select>
              @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-grid gap-2">
              <button class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
              <a href="{{ route('admin.users.index') }}" class="btn btn-secondary"><i class="fas fa-undo"></i> Kembali</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
