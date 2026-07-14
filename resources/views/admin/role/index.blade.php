@extends('layouts.admin')

@section('title', 'Kelola Role')
@section('page-title', 'Kelola Role')

@section('breadcrumb')
  <span class="bc-sep">/</span>
  <span class="bc-current">Kelola Role</span>
@endsection

@section('content')

<div class="page-header">
  <div>
    <h2 class="page-title">Kelola Role Pengguna</h2>
    <p class="page-sub">Ubah peran akses (role) setiap akun pengguna.</p>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="table-wrapper">
  <table class="data-table">
    <thead>
      <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Role Saat Ini</th>
        <th>Ubah Role</th>
        <th class="text-right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($users as $user)
        <tr>
          <td>{{ $user->name }}</td>
          <td>{{ $user->email }}</td>
          <td>
            <span class="badge badge-{{ $user->role }}">{{ ucfirst($user->role) }}</span>
          </td>
          <td>
            <form method="POST" action="{{ route('admin.role.update', $user->id) }}" class="inline-form">
              @csrf
              @method('PUT')
              <select name="role" class="form-input form-input-sm"
                      onchange="this.form.submit()"
                      {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                <option value="admin"  {{ $user->role === 'admin'  ? 'selected' : '' }}>Admin</option>
                <option value="dokter" {{ $user->role === 'dokter' ? 'selected' : '' }}>Dokter</option>
                <option value="pasien" {{ $user->role === 'pasien' ? 'selected' : '' }}>Pasien</option>
              </select>
            </form>
          </td>
          <td class="text-right">
            @if($user->id !== auth()->id())
              <form method="POST" action="{{ route('admin.role.destroy', $user->id) }}" class="inline-form"
                    onsubmit="return confirm('Reset role akun ini ke Pasien?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-icon btn-icon-danger" title="Reset ke Pasien">
                  <i class="fa-solid fa-rotate-left"></i>
                </button>
              </form>
            @else
              <span class="form-hint">Akun Anda</span>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="5" class="text-center">Belum ada data pengguna.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
