@extends('layouts.app')

@section('title', 'Denda')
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
    <a href="{{ route('user.riwayat') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </span>
        <span>Riwayat</span>
    </a>
    <a href="{{ route('user.denda') }}" class="nav-link active">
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
<div x-data="{ showModal: false, modalId: null, modalAmount: 0, payMethod: '' }">

    {{-- Total Denda Card --}}
    <div class="stat-card mb-6" style="background: linear-gradient(135deg, #1e3a8a, #3b82f6); border-color: transparent;">
        <div class="stat-icon bg-white/20 text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div class="stat-label" style="color: rgba(255,255,255,0.7);">Total Denda Aktif</div>
        <div class="stat-value" style="color: white;">Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
    </div>

    {{-- Desktop Table --}}
    <div class="data-card mb-6 hidden md:block">
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Terlambat</th>
                        <th>Denda</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($denda as $item)
                    <tr>
                        <td class="font-medium">{{ $item->buku->judul }}</td>
                        <td>
                            <span class="font-semibold">{{ $item->terlambat ?? 0 }} Hari</span>
                            @if($item->terlambat > 0)
                                <div class="text-xs text-red-500 dark:text-red-400 mt-0.5">Terlambat</div>
                            @else
                                <div class="text-xs text-emerald-500 dark:text-emerald-400 mt-0.5">Tepat Waktu</div>
                            @endif
                        </td>
                        <td class="font-semibold">Rp {{ number_format($item->total_denda, 0, ',', '.') }}</td>
                        <td>
                            @if($item->status_pembayaran == 'belum')
                                <span class="badge-danger">belum</span>
                            @elseif($item->status_pembayaran == 'menunggu')
                                <span class="badge-warning">menunggu</span>
                            @else
                                <span class="badge-success">lunas</span>
                            @endif
                        </td>
                        <td>
                            @if($item->status_pembayaran == 'belum' && $item->total_denda > 0)
                                <button class="btn-primary text-xs"
                                        @click="showModal = true; modalId = {{ $item->id }}; modalAmount = {{ $item->total_denda }}; payMethod = '';">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    Bayar
                                </button>
                            @endif
                            @if($item->status_pembayaran == 'lunas')
                                <div class="flex gap-2">
                                    <a href="{{ route('user.struk', $item->id) }}" target="_blank" class="btn-primary text-xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        Struk
                                    </a>
                                    <a href="{{ route('user.struk.pdf', $item->id) }}" class="btn-secondary text-xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        PDF
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-slate-400">Tidak ada denda</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Mobile Cards --}}
    <div class="md:hidden space-y-4 mb-6">
        @forelse($denda as $item)
        <div class="data-card">
            <div class="data-card-body">
                <h4 class="font-semibold text-slate-800 dark:text-white mb-3">{{ $item->buku->judul }}</h4>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Terlambat</span>
                        <div class="text-right">
                            <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $item->terlambat ?? 0 }} Hari</span>
                            @if($item->terlambat > 0)
                                <div class="text-xs text-red-500 dark:text-red-400">Terlambat</div>
                            @else
                                <div class="text-xs text-emerald-500 dark:text-emerald-400">Tepat Waktu</div>
                            @endif
                        </div>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500 dark:text-slate-400">Denda</span>
                        <span class="font-semibold text-slate-700 dark:text-slate-200">Rp {{ number_format($item->total_denda, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500 dark:text-slate-400">Status</span>
                        @if($item->status_pembayaran == 'belum')
                            <span class="badge-danger">belum</span>
                        @elseif($item->status_pembayaran == 'menunggu')
                            <span class="badge-warning">menunggu</span>
                        @else
                            <span class="badge-success">lunas</span>
                        @endif
                    </div>
                </div>
                @if($item->status_pembayaran == 'belum' && $item->total_denda > 0)
                    <button class="btn-primary w-full justify-center mt-4"
                            @click="showModal = true; modalId = {{ $item->id }}; modalAmount = {{ $item->total_denda }}; payMethod = '';">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Bayar Sekarang
                    </button>
                @endif
                @if($item->status_pembayaran == 'lunas')
                    <div class="flex gap-2 mt-4">
                        <a href="{{ route('user.struk', $item->id) }}" target="_blank" class="btn-primary flex-1 justify-center text-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Struk
                        </a>
                        <a href="{{ route('user.struk.pdf', $item->id) }}" class="btn-secondary flex-1 justify-center text-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            PDF
                        </a>
                    </div>
                @endif
            </div>
        </div>
        @empty
        <div class="data-card">
            <div class="data-card-body text-center py-8 text-slate-400">
                Tidak ada denda
            </div>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="pagination-wrapper">
        {{ $denda->links() }}
    </div>

    {{-- Payment Modal --}}
    <div x-show="showModal"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click.self="showModal = false"
         class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4"
         x-cloak>
        <div x-show="showModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
             @click.stop
             class="data-card w-full max-w-md">
            <div class="data-card-header">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white">Bayar Denda</h3>
                <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="data-card-body">
                <div class="text-center mb-6">
                    <p class="text-sm text-slate-500 dark:text-slate-400 mb-1">Total Pembayaran</p>
                    <p class="text-3xl font-bold text-slate-800 dark:text-white" x-text="'Rp ' + modalAmount.toLocaleString('id-ID')"></p>
                </div>

                <form :action="'{{ route('user.bayar', ':id') }}'.replace(':id', modalId)" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Metode Pembayaran</label>
                        <select name="metode" x-model="payMethod" required class="form-input">
                            <option value="">-- Pilih --</option>
                            <option value="offline">Offline</option>
                            <option value="online">Online</option>
                        </select>
                    </div>

                    <div x-show="payMethod === 'online'" x-transition class="mb-4">
                        <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 text-center mb-3">
                            <img src="{{ asset('images/Qr.jpeg') }}" class="w-28 h-28 mx-auto rounded-lg mb-2 object-contain">
                            <p class="text-xs text-slate-500 dark:text-slate-400">Scan untuk pembayaran</p>
                        </div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Bukti Pembayaran</label>
                        <input type="file" name="bukti" class="form-input text-sm" :required="payMethod === 'online'">
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" class="btn-primary flex-1 justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Kirim
                        </button>
                        <button type="button" @click="showModal = false" class="btn-secondary flex-1 justify-center">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
