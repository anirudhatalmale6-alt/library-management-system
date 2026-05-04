@extends('layouts.app')

@section('title', 'Laporan Peminjaman')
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
    {{-- Filter Form --}}
    <div class="data-card mb-6">
        <div class="data-card-header">
            <h3>Filter Laporan Peminjaman</h3>
        </div>
        <div class="data-card-body">
            <form action="{{ route('kepala.laporan.peminjaman') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Bulan</label>
                    <select name="bulan" class="form-input">
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                                {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Tahun</label>
                    <select name="tahun" class="form-input">
                        @for ($y = date('Y') - 5; $y <= date('Y'); $y++)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Nama</label>
                    <input type="text" name="nama" class="form-input" value="{{ request('nama') }}" placeholder="Cari nama...">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Buku</label>
                    <input type="text" name="buku" class="form-input" value="{{ request('buku') }}" placeholder="Cari buku...">
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        Filter
                    </button>
                    <a href="{{ route('kepala.laporan.peminjaman.cetak', [
                        'bulan' => $bulan,
                        'tahun' => $tahun,
                        'nama' => request('nama'),
                        'buku' => request('buku'),
                    ]) }}" target="_blank" class="btn-success">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Cetak PDF
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Data Table --}}
    <div class="data-card">
        <div class="data-card-header">
            <h3>Laporan Peminjaman Buku</h3>
            <span class="badge-info">{{ $data->total() }} data</span>
        </div>
        <div class="data-card-body p-0">
            <div class="overflow-x-auto">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $i => $d)
                            <tr>
                                <td>{{ $data->firstItem() + $i }}</td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                            {{ strtoupper(substr($d->user->name ?? '-', 0, 1)) }}
                                        </div>
                                        <span class="font-medium">{{ $d->user->name ?? '-' }}</span>
                                    </div>
                                </td>
                                <td>{{ $d->buku->judul ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($d->tanggal_pinjam)->format('d-m-Y') }}</td>
                                <td>
                                    @if ($d->status == 'dipinjam')
                                        <span class="badge-warning">Dipinjam</span>
                                    @elseif($d->status == 'dikembalikan')
                                        <span class="badge-success">Selesai</span>
                                    @elseif($d->status == 'ditolak')
                                        <span class="badge-danger">Ditolak</span>
                                    @else
                                        <span class="badge-neutral">Menunggu</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-slate-400 py-8">Tidak ada data peminjaman</td>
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
