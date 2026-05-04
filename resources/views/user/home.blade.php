@extends('layouts.app')

@section('title', 'Home')
@section('sidebar-brand', 'Anggota')

@section('sidebar-nav')
    <a href="{{ route('user.home') }}" class="nav-link active">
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
<div x-data="heroSlider()" x-init="start()">
    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="stat-card">
            <div class="stat-icon bg-indigo-100 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <div class="stat-value">{{ $bukuDipinjam }}</div>
            <div class="stat-label">Buku Dipinjam</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-emerald-100 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div class="stat-value">{{ $totalPeminjaman }}</div>
            <div class="stat-label">Total Peminjaman</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon bg-red-100 text-red-600 dark:bg-red-500/15 dark:text-red-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="stat-value">Rp {{ number_format($dendaAktif, 0, ',', '.') }}</div>
            <div class="stat-label">Denda Aktif</div>
        </div>
    </div>

    {{-- Hero Slider --}}
    @if($trending->count() > 0)
    <div class="relative h-64 sm:h-80 md:h-96 rounded-2xl overflow-hidden mb-8 shadow-xl">
        @foreach($trending as $i => $buku)
        <div class="absolute inset-0 transition-opacity duration-700"
             :class="currentSlide === {{ $i }} ? 'opacity-100 z-10' : 'opacity-0 z-0'">
            <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}" class="w-full h-full object-cover brightness-50">
            <div class="absolute bottom-6 left-6 sm:bottom-10 sm:left-10 z-20">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-white mb-2">{{ $buku->judul }}</h2>
                <p class="text-sm sm:text-base text-slate-300 mb-4">{{ $buku->penulis }}</p>
                <a href="{{ route('user.buku.detail', $buku->id) }}" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    Lihat Detail
                </a>
            </div>
        </div>
        @endforeach
        {{-- Slider Dots --}}
        <div class="absolute bottom-3 right-4 z-20 flex gap-2">
            @foreach($trending as $i => $buku)
            <button @click="currentSlide = {{ $i }}"
                    class="w-2.5 h-2.5 rounded-full transition-all duration-300"
                    :class="currentSlide === {{ $i }} ? 'bg-white scale-125' : 'bg-white/40 hover:bg-white/60'"></button>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Trending / Populer --}}
    <div class="mb-8">
        <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4">Populer</h3>
        <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-thin">
            @foreach($trending as $buku)
            <a href="{{ route('user.buku.detail', $buku->id) }}"
               class="group flex-shrink-0 w-36 sm:w-40 rounded-2xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <div class="relative h-48 sm:h-52 overflow-hidden">
                    <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 to-transparent p-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <span class="badge-success text-xs">Populer</span>
                    </div>
                </div>
                <div class="p-3">
                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 truncate">{{ $buku->judul }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $buku->penulis }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Baru / New Books --}}
    <div class="mb-4">
        <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4">Baru</h3>
        <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-thin">
            @foreach($baru as $buku)
            <a href="{{ route('user.buku.detail', $buku->id) }}"
               class="group flex-shrink-0 w-36 sm:w-40 rounded-2xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <div class="relative h-48 sm:h-52 overflow-hidden">
                    <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 to-transparent p-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <span class="badge-info text-xs">Baru</span>
                    </div>
                </div>
                <div class="p-3">
                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 truncate">{{ $buku->judul }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $buku->penulis }}</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function heroSlider() {
        return {
            currentSlide: 0,
            totalSlides: {{ $trending->count() }},
            interval: null,
            start() {
                if (this.totalSlides > 1) {
                    this.interval = setInterval(() => {
                        this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
                    }, 4000);
                }
            }
        }
    }
</script>
@endpush
