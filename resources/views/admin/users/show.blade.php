@extends('layouts.app')

@section('title', 'Detail Pengguna')

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <h1 class="page-title">{{ $user->full_name ?: $user->username }}</h1>
        <p class="page-sub">Detail akun pengguna.</p>
    </div>

    <div class="mentor-section">
        <p><strong>Username:</strong> {{ $user->username }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Nomor telepon:</strong> {{ $user->phone_number ?: '—' }}</p>
        <p><strong>Peran:</strong> {{ $user->role }}</p>
        <p><strong>Terdaftar:</strong> {{ $user->created_at?->format('d M Y, H:i') ?? '—' }}</p>
        <div class="form-actions">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn-primary">Edit pengguna</a>
            <a href="{{ route('admin.users.index') }}" class="btn-cancel-link">Kembali ke daftar</a>
        </div>
    </div>
</div>
@endsection
