@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')
@section('sidebar-brand', 'Anggota')

@section('sidebar-nav')
    <a href="{{ route('user.home') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z"/></svg>
        </span>
        <span>Home</span>
    </a>
    <a href="{{ route('user.library') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </span>
        <span>Library</span>
    </a>
    <a href="{{ route('user.riwayat') }}" class="nav-link active">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </span>
        <span>Riwayat</span>
    </a>
    <a href="{{ route('user.denda') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </span>
        <span>Denda</span>
    </a>
    <a href="{{ route('user.profile') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        </span>
        <span>Profile</span>
    </a>
@endsection

@section('content')
    {{-- Header with Search --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h2 class="text-xl font-bold text-slate-800 dark:text-white">Riwayat Peminjaman</h2>
        <form method="GET" class="w-full sm:w-64">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input type="text" name="search" class="form-input pl-9 text-sm" placeholder="Cari buku..." value="{{ request('search') }}">
            </div>
        </form>
    </div>

    {{-- Desktop Table --}}
    <div class="data-card mb-6 hidden md:block">
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayats as $item)
                        @php
                            $terlambat = false;
                            if ($item->status == 'dipinjam' && $item->tanggal_kembali) {
                                $terlambat = now()->gt(\Carbon\Carbon::parse($item->tanggal_kembali));
                            }
                        @endphp
                        <tr>
                            <td class="font-medium">{{ $item->buku->judul ?? '-' }}</td>
                            <td>{{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') : '-' }}</td>
                            <td>{{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') : '-' }}</td>
                            <td>
                                @if($item->status_pengembalian == 'menunggu')
                                    <span class="badge-warning">Menunggu Konfirmasi</span>
                                @elseif($item->status == 'menunggu')
                                    <span class="badge-warning">Menunggu</span>
                                @elseif($item->status == 'dipinjam' && $terlambat)
                                    <span class="badge-danger">Terlambat</span>
                                @elseif($item->status == 'dipinjam')
                                    <span class="badge-info">Dipinjam</span>
                                @elseif($item->status == 'dikembalikan')
                                    <span class="badge-success">Selesai</span>
                                @else
                                    <span class="badge-neutral">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                @if($item->denda > 0)
                                    <span class="text-red-500 dark:text-red-400 font-semibold">
                                        Rp {{ number_format($item->denda, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status == 'dipinjam' && $item->status_pengembalian != 'menunggu')
                                    <form action="{{ route('user.return', $item->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-success text-xs" onclick="return confirm('Ajukan pengembalian buku ini?')">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                            Kembalikan
                                        </button>
                                    </form>
                                @elseif($item->status_pengembalian == 'menunggu')
                                    <span class="text-xs text-purple-500 dark:text-purple-400 font-medium">Menunggu petugas</span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400">Tidak ada data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Mobile Cards --}}
    <div class="md:hidden space-y-4 mb-6">
        @forelse($riwayats as $item)
            @php
                $terlambat = false;
                if ($item->status == 'dipinjam' && $item->tanggal_kembali) {
                    $terlambat = now()->gt(\Carbon\Carbon::parse($item->tanggal_kembali));
                }
            @endphp
            <div class="data-card">
                <div class="data-card-body">
                    <h4 class="font-semibold text-slate-800 dark:text-white mb-3">{{ $item->buku->judul ?? '-' }}</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-slate-500 dark:text-slate-400">Pinjam</span>
                            <span class="text-slate-700 dark:text-slate-200">{{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') : '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500 dark:text-slate-400">Kembali</span>
                            <span class="text-slate-700 dark:text-slate-200">{{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') : '-' }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 dark:text-slate-400">Status</span>
                            @if($item->status_pengembalian == 'menunggu')
                                <span class="badge-warning">Menunggu Konfirmasi</span>
                            @elseif($item->status == 'dipinjam' && $terlambat)
                                <span class="badge-danger">Terlambat</span>
                            @elseif($item->status == 'dipinjam')
                                <span class="badge-info">Dipinjam</span>
                            @elseif($item->status == 'dikembalikan')
                                <span class="badge-success">Selesai</span>
                            @else
                                <span class="badge-neutral">Ditolak</span>
                            @endif
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500 dark:text-slate-400">Denda</span>
                            @if($item->denda > 0)
                                <span class="text-red-500 dark:text-red-400 font-semibold">Rp {{ number_format($item->denda, 0, ',', '.') }}</span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </div>
                    </div>
                    @if($item->status == 'dipinjam' && $item->status_pengembalian != 'menunggu')
                        <form action="{{ route('user.return', $item->id) }}" method="POST" class="mt-4">
                            @csrf
                            <button type="submit" class="btn-success w-full justify-center" onclick="return confirm('Ajukan pengembalian buku ini?')">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                                Kembalikan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="data-card">
                <div class="data-card-body text-center py-8 text-slate-400">
                    Tidak ada data
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="pagination-wrapper">
        {{ $riwayats->links() }}
    </div>
@endsection
