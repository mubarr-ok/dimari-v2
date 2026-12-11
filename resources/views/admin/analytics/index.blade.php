@extends('layouts.app')

@section('title', 'Analytics')

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <h1 class="page-title">Analytics</h1>
        <p class="page-sub">Aktivitas belajar dan kunjungan pengguna.</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><span class="stat-label">Pengguna</span><strong class="stat-num">{{ $totalUsers }}</strong></div>
        <div class="stat-card"><span class="stat-label">Kunjungan halaman</span><strong class="stat-num">{{ $totalVisits }}</strong></div>
        <div class="stat-card"><span class="stat-label">Waktu belajar</span><strong class="stat-value">{{ intdiv($totalLearningTime, 3600) }}j {{ intdiv($totalLearningTime % 3600, 60) }}m</strong></div>
    </div>

    <div class="data-table-wrap" style="margin-top:1.5rem">
        <table class="data-table">
            <thead><tr><th>Pengguna</th><th>Email</th><th>Kunjungan</th><th>Waktu belajar</th><th>Terakhir aktif</th></tr></thead>
            <tbody>
                @forelse($analytics as $analytic)
                    <tr>
                        <td>{{ $analytic->user->full_name ?? $analytic->user->username ?? 'Akun dihapus' }}</td>
                        <td>{{ $analytic->user->email ?? '—' }}</td>
                        <td>{{ $analytic->page_visits }}</td>
                        <td>{{ intdiv($analytic->total_learning_time, 60) }} menit</td>
                        <td>{{ $analytic->last_accessed_at?->format('d M Y, H:i') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-state">Belum ada data aktivitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
