@extends('layouts.app')

@section('title', 'Dashboard Kepala')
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
    {{-- Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {{-- Total Buku --}}
        <div class="stat-card">
            <div class="stat-icon bg-indigo-100 dark:bg-indigo-500/20 text-indigo-600 dark:text-indigo-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <div class="stat-value">{{ number_format($totalBuku) }}</div>
            <div class="stat-label">Total Buku</div>
        </div>

        {{-- Total Anggota --}}
        <div class="stat-card">
            <div class="stat-icon bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div class="stat-value">{{ number_format($totalAnggota) }}</div>
            <div class="stat-label">Total Anggota</div>
        </div>

        {{-- Total Peminjaman --}}
        <div class="stat-card">
            <div class="stat-icon bg-amber-100 dark:bg-amber-500/20 text-amber-600 dark:text-amber-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                </svg>
            </div>
            <div class="stat-value">{{ number_format($totalPeminjaman) }}</div>
            <div class="stat-label">Total Peminjaman</div>
        </div>

        {{-- Total Denda --}}
        <div class="stat-card">
            <div class="stat-icon bg-red-100 dark:bg-red-500/20 text-red-600 dark:text-red-400">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="stat-value">Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
            <div class="stat-label">Total Denda</div>
        </div>
    </div>

    {{-- Data Petugas --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="data-card">
            <div class="data-card-header">
                <h3>Data Petugas</h3>
                <span class="badge-info">{{ count($petugas) }} petugas</span>
            </div>
            <div class="data-card-body p-0">
                <div class="overflow-x-auto">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Aktivitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($petugas as $p)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                                {{ strtoupper(substr($p->name, 0, 1)) }}
                                            </div>
                                            <span class="font-medium">{{ $p->name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $p->email }}</td>
                                    <td><span class="badge-success">Aktif</span></td>
                                    <td class="text-slate-400">-</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-slate-400 py-8">Belum ada data petugas</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Buku Populer --}}
        <div class="data-card">
            <div class="data-card-header">
                <h3>Buku Populer</h3>
                <span class="badge-info">{{ count($bukuPopuler) }} buku</span>
            </div>
            <div class="data-card-body p-0">
                <div class="overflow-x-auto">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Judul Buku</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bukuPopuler as $buku)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center text-white flex-shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                                </svg>
                                            </div>
                                            <span class="font-medium">{{ $buku->judul }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($buku->stok > 5)
                                            <span class="badge-success">Tersedia</span>
                                        @elseif($buku->stok > 0)
                                            <span class="badge-warning">Terbatas</span>
                                        @else
                                            <span class="badge-danger">Habis</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-slate-400 py-8">Belum ada data buku</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
