@extends('layouts.app')

@section('content')
  <div class="page-header">
    <h1><i class="fas fa-users"></i> Manajemen Users</h1>
    <p class="text-muted">Kelola data pengguna sistem</p>
  </div>

  <div class="table-card">
    <div class="table-card-header">
      <h5>Daftar Users</h5>
      <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Tambah User
      </a>
    </div>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>#</th>
            <th><i class="fas fa-user"></i> Name</th>
            <th><i class="fas fa-envelope"></i> Email</th>
            <th><i class="fas fa-tag"></i> Role</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $u)
            <tr>
              <td><strong>#{{ $u->id }}</strong></td>
              <td>{{ $u->name }}</td>
              <td>{{ $u->email }}</td>
              <td>
                <span class="badge bg-{{ $u->role === 'admin' ? 'danger' : ($u->role === 'petugas' ? 'warning' : 'success') }}">
                  {{ ucfirst($u->role) }}
                </span>
              </td>
              <td>
                <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-secondary">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin hapus?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-trash"></i> Hapus
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada users</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3">
    {{ $users->links() }}
  </div>
@endsection

