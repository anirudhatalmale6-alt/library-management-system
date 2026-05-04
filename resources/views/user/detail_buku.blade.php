@extends('layouts.app')

@section('title', 'Detail Buku')
@section('sidebar-brand', 'Anggota')

@section('sidebar-nav')
    <a href="{{ route('user.home') }}" class="nav-link">
        <span class="nav-icon">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z"/></svg>
        </span>
        <span>Home</span>
    </a>
    <a href="{{ route('user.library') }}" class="nav-link active">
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
<div class="max-w-5xl mx-auto">
    {{-- Main Detail Card --}}
    <div class="data-card mb-8">
        <div class="data-card-body">
            <div class="flex flex-col md:flex-row gap-6 md:gap-8">
                {{-- Cover --}}
                <div class="flex-shrink-0 mx-auto md:mx-0">
                    <div class="w-52 h-72 sm:w-60 sm:h-80 rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700 shadow-lg hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
                        <img src="{{ $buku->cover ? asset('storage/' . $buku->cover) : 'https://via.placeholder.com/200' }}"
                             alt="{{ $buku->judul }}"
                             class="w-full h-full object-cover">
                    </div>
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white mb-3">{{ $buku->judul }}</h2>

                    <div class="space-y-1 mb-4">
                        <p class="text-sm text-slate-500 dark:text-slate-400 flex items-center gap-2">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            {{ $buku->penulis }}
                        </p>
                        <p class="text-sm text-slate-500 dark:text-slate-400 flex items-center gap-2">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ $buku->tahun_terbit ?? '-' }}
                        </p>
                        <p class="text-sm text-slate-500 dark:text-slate-400 flex items-center gap-2">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            {{ $buku->kategori->nama ?? '-' }}
                        </p>
                    </div>

                    {{-- Status Badges --}}
                    <div class="flex flex-wrap gap-2 mb-5">
                        <span class="{{ $buku->stok > 0 ? 'badge-success' : 'badge-danger' }}">
                            {{ $buku->stok > 0 ? 'Tersedia' : 'Tidak Tersedia' }}
                        </span>
                        <span class="badge-neutral">
                            Stok: <strong class="ml-1">{{ $buku->stok }}</strong> buku
                        </span>
                    </div>

                    {{-- Borrow / Return Actions --}}
                    @php
                        $pinjaman = \App\Models\Peminjaman::where('user_id', auth()->id())
                            ->where('buku_id', $buku->id)
                            ->whereIn('status', ['menunggu', 'dipinjam'])
                            ->first();
                    @endphp

                    @if(!$pinjaman && $buku->stok > 0)
                    <form action="{{ route('user.pinjam', $buku->id) }}" method="POST" class="flex items-center gap-3 mb-5">
                        @csrf
                        <input type="number" name="jumlah" class="form-input w-20 text-center" min="1" max="{{ min(5, $buku->stok) }}" value="1">
                        <button type="submit" class="btn-primary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            Pinjam Buku
                        </button>
                    </form>
                    @endif

                    @if($pinjaman && $pinjaman->status == 'menunggu')
                    <div class="mb-5">
                        <span class="badge-warning">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Menunggu Persetujuan
                        </span>
                    </div>
                    @endif

                    @if($pinjaman && $pinjaman->status == 'dipinjam')
                    <form action="{{ route('user.return', $pinjaman->id) }}" method="POST" class="mb-5">
                        @csrf
                        <button type="submit" class="btn-success">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                            Return Buku
                        </button>
                    </form>
                    @endif

                    {{-- Description --}}
                    <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        {{ $buku->deskripsi ?? 'Tidak ada deskripsi tersedia untuk buku ini.' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recommendations --}}
    @if($rekomendasi->count() > 0)
    <div class="mb-4">
        <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4">Rekomendasi Buku</h3>
        <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-thin">
            @foreach($rekomendasi as $item)
            <a href="{{ route('user.buku.detail', $item->id) }}"
               class="group flex-shrink-0 w-40 data-card hover:shadow-lg hover:-translate-y-1 transition-all duration-300 overflow-hidden">
                <div class="h-32 overflow-hidden">
                    <img src="{{ $item->cover ? asset('storage/' . $item->cover) : 'https://via.placeholder.com/150' }}"
                         alt="{{ $item->judul }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="p-3">
                    <p class="text-sm font-medium text-slate-800 dark:text-slate-100 truncate">{{ $item->judul }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
