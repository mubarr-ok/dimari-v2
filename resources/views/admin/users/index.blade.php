@extends('layouts.app')

@section('title', 'Pengguna')

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <h1 class="page-title">Pengguna</h1>
        <p class="page-sub">Kelola akun dan peran pengguna DIMARI.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="data-table-wrap">
        <div style="display:flex;justify-content:space-between;align-items:center;padding:1rem;">
            <span class="text-muted">{{ $users->total() }} pengguna</span>
            <a href="{{ route('admin.users.create') }}" class="btn-primary">Tambah pengguna</a>
        </div>
        <table class="data-table">
            <thead>
                <tr><th>Username</th><th>Nama</th><th>Email</th><th>Peran</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->full_name ?? '—' }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="role-badge role-{{ $user->role }}">{{ $user->role }}</span></td>
                        <td>
                            <a href="{{ route('admin.users.show', $user) }}" class="btn-edit">Lihat</a>
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn-edit">Edit</a>
                            @if(!$user->is(auth()->user()))
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" style="display:inline" onsubmit="return confirm('Hapus akun ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-state">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:1rem">{{ $users->links() }}</div>
</div>
@endsection
