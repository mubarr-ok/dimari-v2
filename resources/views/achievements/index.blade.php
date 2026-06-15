@extends('layouts.app')
@section('title', 'Achievements')

@section('content')
<div class="achievements-page">

    <div class="ach-header">
        <h2 class="page-title">🏆 Achievements</h2>
        <p class="page-sub">Kumpulkan badge dengan menyelesaikan tantangan di DIMARI</p>
    </div>

    {{-- Stats --}}
    <div class="stats-grid" style="margin-bottom:2rem;">
        <div class="stat-card">
            <div class="stat-num">{{ $unlockedCount }}</div>
            <div class="stat-label">Achievement Diraih</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ count($allAchievements) - $unlockedCount }}</div>
            <div class="stat-label">Belum Terbuka</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">{{ $unlockedCount > 0 ? round(($unlockedCount / count($allAchievements)) * 100) : 0 }}%</div>
            <div class="stat-label">Kompletasi</div>
        </div>
    </div>

    {{-- Progress bar --}}
    <div class="progress-section" style="margin-bottom:2rem;">
        <div class="progress-header">
            <span>Progress Achievement</span>
            <span>{{ $unlockedCount }} / {{ count($allAchievements) }}</span>
        </div>
        <div class="progress-track">
            <div class="progress-fill"style="width: {{count($allAchievements) > 0 ? round(($unlockedCount / count($allAchievements)) * 100) : 0 }}%;">
            </div>
        </div>
    </div>

    {{-- Grid Achievements --}}
    <div class="ach-grid">
        @foreach($allAchievements as $ach)
            @php $earned = isset($earnedByKey[$ach['key']]); @endphp
            <div class="ach-card {{ $earned ? 'earned' : 'locked' }}">
                <div class="ach-icon-wrap">
                    <span class="ach-icon">{{ $ach['icon'] }}</span>
                    @if(!$earned)
                        <div class="ach-lock">🔒</div>
                    @endif
                </div>
                <div class="ach-name">{{ $ach['name'] }}</div>
                <div class="ach-desc">{{ $ach['desc'] }}</div>
                @if($earned)
                    <div class="ach-date">
                        ✅ {{ \Carbon\Carbon::parse($earnedByKey[$ach['key']]->date_earned)->format('d M Y') }}
                    </div>
                @endif
            </div>
        @endforeach
    </div>

</div>
@endsection
