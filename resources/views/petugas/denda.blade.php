@extends('layouts.app')
@section('title', 'Kelola Denda')
@section('sidebar-brand', 'Petugas')

@section('sidebar-nav')
    <a href="{{ route('petugas.home') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z"/></svg>
        </span>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('petugas.anggota') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </span>
        <span>Kelola Anggota</span>
    </a>
    <a href="{{ route('petugas.kategori') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
        </span>
        <span>Kelola Kategori</span>
    </a>
    <a href="{{ route('petugas.buku') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
        </span>
        <span>Kelola Buku</span>
    </a>
    <a href="{{ route('petugas.peminjaman') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
        </span>
        <span>Peminjaman</span>
    </a>
    <a href="{{ route('petugas.pengembalian') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
        </span>
        <span>Pengembalian</span>
    </a>
    <a href="{{ route('petugas.denda') }}" class="nav-link active">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </span>
        <span>Kelola Denda</span>
    </a>
@endsection

@section('content')
    <div x-data="{ showImageModal: false, imageSrc: '' }">
        {{-- Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-800 dark:text-white">Kelola Denda</h2>
        </div>

        {{-- Total Denda Card --}}
        <div class="stat-card mb-6" style="background: linear-gradient(135deg, #ef4444, #dc2626); border-color: transparent;">
            <div class="stat-icon bg-white/20 text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="stat-value" style="color: white !important;">Rp {{ number_format($totalDenda) }}</div>
            <div class="stat-label" style="color: rgba(255,255,255,0.8) !important;">Total Denda Aktif</div>
        </div>

        {{-- Table --}}
        <div class="data-card">
            <div class="data-card-body p-0">
                <div class="overflow-x-auto">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Buku</th>
                                <th>Terlambat</th>
                                <th>Total</th>
                                <th>Metode</th>
                                <th>Bukti</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                                <tr>
                                    <td class="font-medium">{{ $item->user->name }}</td>
                                    <td>{{ $item->buku->judul }}</td>
                                    <td>
                                        <span class="badge-danger">{{ (int) $item->terlambat }} Hari</span>
                                    </td>
                                    <td class="font-semibold text-slate-700 dark:text-slate-200">
                                        Rp {{ number_format($item->denda, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        @if ($item->metode_pembayaran == 'online')
                                            <span class="badge-warning">Online</span>
                                        @elseif($item->metode_pembayaran == 'offline')
                                            <span class="badge-success">Offline</span>
                                        @else
                                            <span class="text-slate-400 dark:text-slate-500">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->bukti_pembayaran)
                                            <img src="{{ asset('storage/' . $item->bukti_pembayaran) }}"
                                                 alt="Bukti"
                                                 class="w-14 h-14 rounded-lg object-cover cursor-pointer shadow-sm hover:shadow-md hover:scale-105 transition-all duration-200"
                                                 @click="imageSrc = '{{ asset('storage/' . $item->bukti_pembayaran) }}'; showImageModal = true">
                                        @else
                                            <span class="text-slate-400 dark:text-slate-500 text-sm">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->status_pembayaran == 'menunggu')
                                            <span class="badge-warning">Menunggu</span>
                                        @elseif($item->status_pembayaran == 'lunas')
                                            <span class="badge-success">Lunas</span>
                                        @else
                                            <span class="badge-danger">Belum</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->status_pembayaran == 'menunggu')
                                            <div class="flex items-center gap-2">
                                                <form action="{{ route('petugas.konfirmasi', $item->id) }}" method="POST" onsubmit="return confirm('Konfirmasi pembayaran ini?')">
                                                    @csrf
                                                    <button type="submit" class="btn-success text-xs px-3 py-1.5">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                        Konfirmasi
                                                    </button>
                                                </form>
                                                <form action="{{ route('petugas.tolak', $item->id) }}" method="POST" onsubmit="return confirm('Tolak pembayaran ini?')">
                                                    @csrf
                                                    <button type="submit" class="btn-danger text-xs px-3 py-1.5">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        Tolak
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="text-slate-400 dark:text-slate-500">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-slate-400 dark:text-slate-500 py-8">Tidak ada data denda</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-sm text-slate-500 dark:text-slate-400">
                Menampilkan {{ $data->firstItem() ?? 0 }} - {{ $data->lastItem() ?? 0 }}
                dari {{ $data->total() }} data
            </p>
            <div class="pagination-wrapper">
                {{ $data->links() }}
            </div>
        </div>

        {{-- Image Preview Modal --}}
        <div x-show="showImageModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm"
             @click.self="showImageModal = false"
             x-cloak>
            <div class="relative max-w-3xl max-h-[85vh]">
                <button @click="showImageModal = false"
                        class="absolute -top-3 -right-3 w-8 h-8 bg-white dark:bg-slate-800 rounded-full shadow-lg flex items-center justify-center text-slate-500 hover:text-slate-700 dark:hover:text-white transition z-10">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <img :src="imageSrc" alt="Bukti Pembayaran" class="max-w-full max-h-[80vh] rounded-xl shadow-2xl object-contain">
            </div>
        </div>
    </div>
@endsection
