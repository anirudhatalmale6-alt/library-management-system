@extends('layouts.app')

@section('title', 'Laporan Anggota')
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
    {{-- Data Table --}}
    <div class="data-card">
        <div class="data-card-header">
            <h3>Data Anggota</h3>
            <div class="flex items-center gap-2">
                <span class="text-sm text-slate-500 dark:text-slate-400">
                    Menampilkan {{ $data->firstItem() ?? 0 }} - {{ $data->lastItem() ?? 0 }} dari {{ $data->total() }} data
                </span>
            </div>
        </div>
        <div class="data-card-body p-0">
            <div class="overflow-x-auto">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $d)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                            {{ strtoupper(substr($d->name, 0, 1)) }}
                                        </div>
                                        <span class="font-medium">{{ $d->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $d->email }}</td>
                                <td>{{ $d->no_telepon ?? '-' }}</td>
                                <td><span class="badge-success">Aktif</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-slate-400 py-8">Tidak ada data anggota</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    @if($data->hasPages())
    <div class="pagination-wrapper mt-6">
        {{ $data->links() }}
    </div>
    @endif
@endsection
