@extends('layouts.app')

@section('title', 'Security Monitoring')
@section('sidebar-brand', 'Kepala')

@section('sidebar-nav')
    {{-- Dashboard --}}
    <a href="{{ route('kepala.home') }}" class="nav-link {{ request()->routeIs('kepala.home') ? 'active' : '' }}">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z"/>
            </svg>
        </span>
        <span>Dashboard</span>
    </a>

    {{-- Kelola Petugas --}}
    <a href="{{ route('kepala.petugas') }}" class="nav-link {{ request()->routeIs('kepala.petugas*') ? 'active' : '' }}">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </span>
        <span>Kelola Petugas</span>
    </a>

    {{-- Anggota --}}
    <a href="{{ route('kepala.laporan.anggota') }}" class="nav-link {{ request()->routeIs('kepala.laporan.anggota') ? 'active' : '' }}">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </span>
        <span>Anggota</span>
    </a>

    {{-- Laporan Peminjaman --}}
    <a href="{{ route('kepala.laporan.peminjaman') }}" class="nav-link {{ request()->routeIs('kepala.laporan.peminjaman*') ? 'active' : '' }}">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </span>
        <span>Laporan Peminjaman</span>
    </a>

    {{-- Laporan Denda --}}
    <a href="{{ route('kepala.laporan.denda') }}" class="nav-link {{ request()->routeIs('kepala.laporan.denda*') ? 'active' : '' }}">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </span>
        <span>Laporan Denda</span>
    </a>

    {{-- Security Monitoring --}}
    <a href="{{ route('kepala.security') }}" class="nav-link {{ request()->routeIs('kepala.security') ? 'active' : '' }}">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
        </span>
        <span>Security Monitoring</span>
    </a>
@endsection

@section('content')
<div x-data="{ searchQuery: '' }">

    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-indigo-100 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div class="stat-value">{{ $logs->total() }}</div>
            <div class="stat-label">Total Logs</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-red-100 dark:bg-red-500/20 text-red-600 dark:text-red-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div class="stat-value">{{ $logs->where('level', 'HIGH')->count() }}</div>
            <div class="stat-label">HIGH Risk</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-amber-100 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="stat-value">{{ $logs->where('level', 'MEDIUM')->count() }}</div>
            <div class="stat-label">MEDIUM Risk</div>
        </div>
    </div>

    {{-- Search --}}
    <div class="mb-6">
        <div class="relative max-w-md">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text"
                   class="form-input pl-10"
                   placeholder="Cari email / IP..."
                   x-model="searchQuery">
        </div>
    </div>

    {{-- Security Log Table --}}
    <div class="data-card">
        <div class="data-card-header">
            <h3 class="flex items-center gap-2">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                Security Monitoring System (AI IDS)
            </h3>
            <span class="badge-danger">Live</span>
        </div>
        <div class="data-card-body p-0">
            <div class="overflow-x-auto">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Email</th>
                            <th>IP</th>
                            <th>Status</th>
                            <th>Level</th>
                            <th>Risk Score</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            <tr x-show="searchQuery === '' || '{{ strtolower($log->email) }} {{ strtolower($log->ip) }}'.includes(searchQuery.toLowerCase())"
                                class="{{ $log->level == 'HIGH' ? 'bg-red-50 dark:bg-red-900/20' : ($log->level == 'MEDIUM' ? 'bg-amber-50 dark:bg-amber-900/20' : '') }}">
                                <td>
                                    <span class="font-medium">{{ $log->email }}</span>
                                </td>
                                <td>
                                    <code class="text-xs bg-slate-100 dark:bg-slate-700 px-2 py-1 rounded font-mono">{{ $log->ip }}</code>
                                </td>
                                <td>{{ $log->status }}</td>
                                <td>
                                    @if($log->level == 'HIGH')
                                        <span class="badge-danger">HIGH</span>
                                    @elseif($log->level == 'MEDIUM')
                                        <span class="badge-warning">MEDIUM</span>
                                    @else
                                        <span class="badge-success">LOW</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <div class="w-16 h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                                            <div class="h-full rounded-full {{ $log->risk_score >= 0.7 ? 'bg-red-500' : ($log->risk_score >= 0.4 ? 'bg-amber-500' : 'bg-emerald-500') }}"
                                                 style="width: {{ min($log->risk_score * 100, 100) }}%"></div>
                                        </div>
                                        <span class="text-xs font-mono font-semibold">{{ number_format($log->risk_score, 2) }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-xs text-slate-500 dark:text-slate-400">{{ $log->created_at }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    @if($logs->hasPages())
    <div class="pagination-wrapper mt-6">
        {{ $logs->links() }}
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
    // Auto-refresh every 10 seconds
    setInterval(() => location.reload(), 10000);
</script>
@endpush
