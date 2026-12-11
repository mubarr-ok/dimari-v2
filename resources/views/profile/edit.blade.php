@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="profile-container">
    <div class="profile-section">
        <h1 class="section-title">Pengaturan profil</h1>
        <p>Kelola profil dan avatar dari halaman profil.</p>
        <a href="{{ route('profile') }}" class="btn-primary">Buka profil</a>
    </div>
</div>
@endsection
